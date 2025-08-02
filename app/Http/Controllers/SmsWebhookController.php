<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SmsWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $event = $request->input('event');
        $payload = $request->input('payload');

        // Log the incoming request
        Log::info('SMS Webhook received', [
            'event' => $event,
            'payload' => $payload
        ]);

        // Process only "sms:delivered" events
        if ($event === 'sms:delivered') {
            $messageId = $payload['id'] ?? null;
            $phone = $payload['phoneNumber'] ?? null;
            $status = $payload['state'] ?? 'Delivered';
            $timestamp = $payload['timestamp'] ?? now();

            // Example: Save to database (optional)
            \App\Models\SmsStatus::updateOrCreate(
                ['message_id' => $messageId],
                [
                    'phone_number' => $phone,
                    'status' => $status,
                    'delivered_at' => $timestamp,
                ]
            );

            return response()->json(['message' => 'Delivery report handled'], 200);
        }

        return response()->json(['message' => 'Unhandled event'], 200);
    }
}
