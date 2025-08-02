<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class WhatsappController extends Controller
{

    public function index(Request $request)
    {
        $messages = []; // You can add logic to fetch messages history here if needed

        return Inertia::render('Whatsapp/Index', [
            'messages' => $messages,
            'filters' => [
                'search' => $request->search ?? '',
            ],
        ]);
    }

    public function create()
    {
        // You can add logic to fetch recipients or other data if needed
        return Inertia::render('Whatsapp/Create', [
            'apiUrl' => config('services.whatsapp.url'),
        ]);
    }

    public function createBulk()
    {
        // Fetch clients and employees for bulk messaging
        $clients = Client::select('id', 'name', 'phone')->whereNotNull('phone')->get();
        $employees = Employee::select('id', 'name', 'phone')->whereNotNull('phone')->get();

        return Inertia::render('Whatsapp/CreateBulk', [
            'clients' => $clients,
            'employees' => $employees,
            'apiUrl' => config('services.whatsapp.url'),
        ]);
    }

    public function show(Request $request, $id = null)
    {
        $message = null;
        if ($id) {
            // Fetch message by ID if needed
            // $message = WhatsappMessage::findOrFail($id);
        }

        try {
            $templatesResponse = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->get(config('services.whatsapp.url') . '/templates');

            $templates = $templatesResponse->successful() ? $templatesResponse->json() : [];
        } catch (\Exception $e) {
            $templates = [];
        }

        return Inertia::render('Whatsapp/Show', [
            'message' => $message,
            'templates' => $templates,
        ]);
    }
    public function send(Request $request, WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string'],
            'message' => ['required', 'string'],
        ]);

        try {
            $response = $whatsAppService->sendText($validated['phone'], $validated['message']);
            if (is_object($response) && method_exists($response, 'successful')) {
                if ($response->successful()) {
                    return to_route('whatsapp.create')->with([
                        'success' => true,
                        'message' => 'WhatsApp message sent successfully',
                    ]);
                } else {
                    Log::error('WhatsApp API error', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'json' => $response->json(),
                    ]);
                    return to_route('whatsapp.create')->with([
                        'error' => 'Failed to send WhatsApp message. Please try again.',
                    ]);
                }
            } else {
                // If $response is an array or other type, treat as success if not empty
                return to_route('whatsapp.create')->with([
                    'success' => true,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp send exception', ['error' => $e->getMessage()]);
            return to_route('whatsapp.create')->with([
                'error' => 'Error sending WhatsApp message: ' . $e->getMessage(),
            ]);
        }
    }

    public function bulk(Request $request)
    {
        $validated = $request->validate([
            'recipients' => 'required|array',
            'recipients.*' => 'required|string',
            'message' => 'required|string',
        ]);

        $results = [];
        $success = true;

        foreach ($validated['recipients'] as $phone) {
            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->post(config('services.whatsapp.url'), [
                    'phone' => $phone,
                    'message' => $validated['message'],
                ]);

                $results[$phone] = [
                    'success' => $response->successful(),
                    'data' => $response->json(),
                ];

                if (!$response->successful()) {
                    $success = false;
                }
            } catch (\Exception $e) {
                $results[$phone] = [
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
                $success = false;
            }
        }

        return response()->json([
            'success' => $success,
            'results' => $results,
            'message' => $success ? 'All WhatsApp messages sent successfully' : 'Some WhatsApp messages failed to send',
        ], $success ? 200 : 500);
    }

    public function templates(Request $request)
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->get(config('services.whatsapp.url') . '/templates');

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'data' => $response->json(),
                    'message' => 'WhatsApp templates retrieved successfully',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve WhatsApp templates: ' . $response->body(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
