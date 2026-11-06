<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'gateway',
        'recipient_phone',
        'message_type',
        'sender_id',
        'template_id',
        'status',
        'gateway_message_id',
        'error_details',
        'is_simulation',
    ];

    protected $casts = [
        'is_simulation' => 'boolean',
    ];

    /**
     * Return safely masked phone number e.g. +91 98****3210
     */
    public function getMaskedPhoneAttribute(): string
    {
        $p = (string) $this->recipient_phone;
        if (strlen($p) <= 6) {
            return '******';
        }
        return substr($p, 0, 4) . '****' . substr($p, -3);
    }
}

