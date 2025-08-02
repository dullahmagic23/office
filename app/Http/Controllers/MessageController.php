<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Models\Message;
use App\Services\SmsGatewayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Message::with('messageable');

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('messageable', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($dateRange = $request->date_range) {
            // date filter logic (today, yesterday, last 7/30 days, etc.)
            $now = now();
            switch ($dateRange) {
                case 'today':
                    $query->whereDate('created_at', $now);
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', $now->subDay());
                    break;
                case 'last_7_days':
                    $query->whereBetween('created_at', [$now->subDays(6), $now]);
                    break;
                case 'last_30_days':
                    $query->whereBetween('created_at', [$now->subDays(29), $now]);
                    break;
                case 'this_month':
                    $query->whereMonth('created_at', $now->month);
                    break;
                case 'last_month':
                    $query->whereMonth('created_at', $now->clone()->subMonth()->month);
                    break;
            }
        }

        if ($type = $request->recipient_type) {
            $query->where('messageable_type', "App\\Models\\" . ucfirst($type));
        }

        $messages = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return inertia('Messages/Index', [
            'messages' => $messages->through(fn($msg) => [
                'id' => $msg->id,
                'message' => $msg->message,
                'status' => $msg->status,
                'created_at' => $msg->created_at->toDateTimeString(),
                'receiver' => $msg->messageable->name ?? 'Unknown',
                'messageable' => $msg->messageable ? [
                    'name' => $msg->messageable->name,
                    'phone' => $msg->messageable->phone,
                    'type' => class_basename($msg->messageable_type),
                ] : null,
            ]),
            'filters' => $request->only('search', 'status', 'date_range', 'recipient_type'),
        ]);

    }



    public function create(): Response
    {
        $clients = Client::select('id', 'name', 'phone')->get();
        $employees = Employee::select('id', 'name', 'phone')->get();
        return inertia('Messages/CreateSingle', compact('employees','clients'));
    }

    public function store(Request $request, SmsGatewayService $smsGatewayService)
    {
        $validated = $request->validate([
            'messageable_id' => 'required|integer',
            'messageable_type' => 'required|string',
            'message' => 'required|string',
            'numbers' => 'required|string',
        ]);

        try {
            $message=$smsGatewayService->send([$validated['numbers']], $validated['message']);
        } catch(\Exception $e){
            return redirect()->route('messages.index')->with('error', 'Message failed to send. Please try again.');
        }

        $recipientModel = app($validated['messageable_type']);
        $recipient = $recipientModel::findOrFail($validated['messageable_id']);

         $recipient->messages()->create([
             'message_id' => $message['id'],
            'message' => $validated['message'],
            'status' => 'sent',
        ]);

        return redirect()->route('messages.index')->with('success', 'Message sent successfully.');
    }

    public function show(Message $message): Response
    {
        $message->load('messageable');
        return inertia('Messages/Show', [
            'message' => [
                'message_id' => $message->message_id,
                'id' => $message->id,
                'message' => $message->message,
                'status' => $message->status,
                'created_at' => $message->created_at->toDateTimeString(),
                'messageable' => $message->messageable ? [
                    'name' => $message->messageable->name,
                    'phone' => $message->messageable->phone,
                    'type' => class_basename($message->messageable_type),
                    'id' => $message->messageable_id
                ] : null
            ]
        ]);
    }

    public function createBulk(): Response
    {
        $clients = Client::select('id', 'name', 'phone')->get();
        $employees = Employee::select('id', 'name', 'phone')->get();
        return inertia('Messages/CreateBulk', compact('employees', 'clients'));

    }

    public function storeBulk(Request $request, SmsGatewayService $smsGatewayService)
    {
        $data = $request->validate([
            'recipients' => ['required', 'array'],
            'recipients.*.phone' => ['required', 'string'],
            'recipients.*.type' => ['required', 'string', 'in:client,employee'],
            'recipients.*.id' => ['required', 'integer'],
            'message' => ['required', 'string', 'max:1600'],
        ]);

        $recipients = $data['recipients'];
        $messageText = $data['message'];

        $phones = array_map(fn($r) => $r['phone'], $recipients);

        if (empty($phones)) {
            return back()->withErrors(['phones' => 'No valid phone numbers provided.'])->withInput();
        }

        try {
            $smsGatewayService->send($phones, $messageText);
        } catch (\Exception $e) {
            return back()->withErrors(['phones' => 'Message failed to send. Please try again.'])->withInput();
        }

        foreach ($recipients as $recipient) {
            $messagableType = match ($recipient['type']) {
                'client' => Client::class,
                'employee' => Employee::class,
                default => null,
            };

            if (!$messagableType) {
                continue;
            }

            Message::create([
                'phone' => $recipient['phone'],
                'message' => $messageText,
                'messageable_type' => $messagableType,
                'messageable_id' => $recipient['id'],
                'status' => 'sent',
            ]);
        }

        return to_route('messages.index')->with('success', 'Messages sent successfully.');
    }

    public function getDeliveryReport($message_id)
    {
//        dd($message_id);
        // Define the SMS Gateway username and password
        $username = config('services.sms_gateway.username');
        $password = config('services.sms_gateway.password');

        // Send request to SMS Gateway API using Basic Authentication
        $response = Http::withBasicAuth($username, $password) // Basic Auth
        ->get('https://api.sms-gate.app/3rdparty/v1/status', [
            'message_id' => $message_id,
        ]);

        // Check for a successful response
        if ($response->successful()) {
            return response()->json($response->json());
        }

        // Handle error (e.g., bad request, no message found)
        return response()->json(['error' => 'Failed to fetch delivery report'], 400);
    }


    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Message deleted successfully');
    }
}
