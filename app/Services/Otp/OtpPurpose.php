<?php

namespace App\Services\Otp;

final class OtpPurpose
{
    public const CUSTOMER_REGISTRATION = 'customer_registration';
    public const CUSTOMER_LOGIN = 'customer_login';
    public const PARTNER_REGISTRATION = 'partner_registration';
    public const PARTNER_LOGIN = 'partner_login';
    public const PARTNER_AGREEMENT = 'partner_agreement';

    public const ALL = [
        self::CUSTOMER_REGISTRATION,
        self::CUSTOMER_LOGIN,
        self::PARTNER_REGISTRATION,
        self::PARTNER_LOGIN,
        self::PARTNER_AGREEMENT,
    ];

    public const PUBLIC_AUTH_PURPOSES = [
        self::CUSTOMER_REGISTRATION,
        self::CUSTOMER_LOGIN,
        self::PARTNER_REGISTRATION,
        self::PARTNER_LOGIN,
    ];

    public static function labels(): array
    {
        return [
            self::CUSTOMER_REGISTRATION => 'Customer Registration OTP',
            self::CUSTOMER_LOGIN => 'Customer Login OTP',
            self::PARTNER_REGISTRATION => 'Partner Registration OTP',
            self::PARTNER_LOGIN => 'Partner Login OTP',
            self::PARTNER_AGREEMENT => 'Partner Agreement Verification OTP',
        ];
    }

    public static function isValid(string $purpose): bool
    {
        return in_array($purpose, self::ALL, true);
    }
}
