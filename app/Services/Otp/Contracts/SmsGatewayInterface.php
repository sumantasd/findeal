<?php

namespace App\Services\Otp\Contracts;

interface SmsGatewayInterface
{
    /**
     * Send SMS / OTP message.
     *
     * @param string $phone E.164 or 10-digit Indian mobile number
     * @param string $message Text content or OTP payload
     * @param array $options Additional metadata (template_id, entity_id, etc.)
     * @return array [
     *     'success' => bool,
     *     'gateway' => string,
     *     'message_id' => ?string,
     *     'status' => string,
     *     'raw_response' => mixed,
     *     'is_simulation' => bool
     * ]
     */
    public function send(string $phone, string $message, array $options = []): array;
}

