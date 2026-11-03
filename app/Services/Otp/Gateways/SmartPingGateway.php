<?php

namespace App\Services\Otp\Gateways;

use App\Services\Otp\Contracts\SmsGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmartPingGateway implements SmsGatewayInterface
{
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config ?: config('sms.smartping', []);
    }

    public function send(string $phone, string $message, array $options = []): array
    {
        $apiUrl = $this->config['api_url'] ?? '';
        $username = $this->config['username'] ?? '';
        $password = $this->config['password'] ?? '';
        $senderId = $options['sender_id'] ?? ($this->config['sender_id'] ?? 'FNDEAL');
        $entityId = $options['entity_id'] ?? ($this->config['entity_id'] ?? '');
        $templateId = $options['template_id'] ?? ($this->config['template_id'] ?? '');

        // Pre-flight check: if credentials are missing, do not falsely claim delivery
        if (empty($apiUrl) || empty($username) || empty($password)) {
            Log::warning("[SmartPing Gateway] Dispatch aborted: Missing carrier credentials in environment configuration.", [
                'recipient' => $phone,
            ]);

            return [
                'success' => false,
                'gateway' => 'smartping',
                'message_id' => null,
                'status' => 'CONFIG_MISSING',
                'message' => 'SmartPing credentials (SMARTPING_USERNAME, SMARTPING_PASSWORD) are not configured in .env',
                'raw_response' => null,
                'is_simulation' => false,
            ];
        }

        try {
            $payload = [
                'username' => $username,
                'password' => $password,
                'to' => $phone,
                'sender' => $senderId,
                'message' => $message,
            ];

            if (!empty($entityId)) {
                $payload['entity_id'] = $entityId;
            }
            if (!empty($templateId)) {
                $payload['template_id'] = $templateId;
            }

            $response = Http::timeout(10)->post($apiUrl, $payload);

            if ($response->successful()) {
                $data = $response->json() ?? [];
                return [
                    'success' => true,
                    'gateway' => 'smartping',
                    'message_id' => $data['msgid'] ?? ($data['message_id'] ?? 'SP-' . uniqid()),
                    'status' => 'DELIVERED_TO_GATEWAY',
                    'message' => 'SMS accepted by SmartPing gateway.',
                    'raw_response' => $data,
                    'is_simulation' => false,
                ];
            }

            Log::error("[SmartPing Gateway] HTTP error from carrier gateway: " . $response->body());
            return [
                'success' => false,
                'gateway' => 'smartping',
                'message_id' => null,
                'status' => 'GATEWAY_ERROR',
                'message' => 'SmartPing gateway responded with HTTP ' . $response->status(),
                'raw_response' => $response->body(),
                'is_simulation' => false,
            ];
        } catch (\Throwable $e) {
            Log::error("[SmartPing Gateway] Exception during dispatch: " . $e->getMessage());
            return [
                'success' => false,
                'gateway' => 'smartping',
                'message_id' => null,
                'status' => 'CONNECTION_EXCEPTION',
                'message' => $e->getMessage(),
                'raw_response' => null,
                'is_simulation' => false,
            ];
        }
    }
}

