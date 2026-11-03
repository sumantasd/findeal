<?php

namespace App\Services\Otp\Gateways;

use App\Services\Otp\Contracts\SmsGatewayInterface;
use Illuminate\Support\Facades\Log;

class TestSmsGateway implements SmsGatewayInterface
{
    public function send(string $phone, string $message, array $options = []): array
    {
        Log::info("[FINDEAL SMS TEST DRIVER] Outgoing message dispatched to test log.", [
            'recipient' => $phone,
            'message' => $message,
            'options' => $options,
            'driver' => 'test',
            'simulated_at' => now()->toIso8601String(),
        ]);

        return [
            'success' => true,
            'gateway' => 'test',
            'message_id' => 'SIM-' . uniqid(),
            'status' => 'SIMULATED_TEST_MODE',
            'message' => 'Simulated dispatch via Test Driver. Live SMS disabled pending carrier credentials.',
            'raw_response' => [
                'driver' => 'test',
                'recipient' => $phone,
                'logged' => true,
            ],
            'is_simulation' => true,
        ];
    }
}

