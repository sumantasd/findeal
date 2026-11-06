<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'type',
        'priority',
        'target_audience',
        'channels',
        'scheduled_at',
        'status',
        'in_app_delivery_status',
        'sms_delivery_status',
        'email_delivery_status',
        'sent_by',
        'sent_at',
        'recipients_count',
    ];

    protected $casts = [
        'channels' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'recipients_count' => 'integer',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function recipients()
    {
        return $this->hasMany(SystemNotificationRecipient::class, 'notification_id');
    }
}

