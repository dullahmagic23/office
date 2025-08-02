<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsGatewayService
{
    protected string $username;
    protected string $password;
    protected string $endpoint;

    public function __construct()
    {
        $this->username = config('services.sms_gateway.username');
        $this->password = config('services.sms_gateway.password');
        $this->endpoint = config('services.sms_gateway.url');
    }

    /**
     * Send SMS to one or more recipients.
     *
     * @param array $phoneNumbers
     * @param string $message
     * @return array
     * @throws \Exception
     */
    public function send(array $phoneNumbers, string $message): array
    {
        $response = Http::withBasicAuth($this->username, $this->password)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post($this->endpoint, [
                'message' => $message,
                'phoneNumbers' => $phoneNumbers,
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('SMS sending failed', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        throw new \Exception('Failed to send SMS: ' . $response->body());
    }
}
