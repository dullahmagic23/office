<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected $apiUrl;
    protected $phoneNumberId;
    protected $accessToken;

    public function __construct()
    {
        $this->apiUrl = config('services.whatsapp.url');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');;
        $this->accessToken = config('services.whatsapp.access_token');
    }

    public function sendText($to, $message)
    {
        $templateResponse = Http::withHeaders([
            'Authorization' => "Bearer {$this->accessToken}",
            'Content-Type' => 'application/json',
        ])->post("{$this->apiUrl}/{$this->phoneNumberId}/messages", [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => 'hello_world',
                'language' => [
                    'code' => 'en_US',
                ],
            ],
        ]);

        // Optional: Log or handle template response
        if (!$templateResponse->successful()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send template message.',
                'details' => $templateResponse->json(),
            ], $templateResponse->status());
        }

        // Step 2: Send the actual text message
        $textResponse = Http::withHeaders([
            'Authorization' => "Bearer {$this->accessToken}",
            'Content-Type' => 'application/json',
        ])->post("{$this->apiUrl}/{$this->phoneNumberId}/messages", [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => [
                'body' => $message,
            ],
        ]);

        if ($textResponse->successful()) {
            return response()->json([
                'status' => 'success',
                'message_id' => $textResponse->json()['messages'][0]['id'] ?? null,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send text message.',
                'details' => $textResponse->json(),
            ], $textResponse->status());
        }
    }
}
