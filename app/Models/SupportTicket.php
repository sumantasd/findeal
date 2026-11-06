<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_no',
        'application_id',
        'user_id',
        'subject',
        'category',
        'priority',
        'status',
        'due_date',
        'assigned_employee_id',
        'resolution_notes',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id');
    }

    public function publicMessages()
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id')->where('is_internal', false);
    }

    public function internalNotes()
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id')->where('is_internal', true);
    }
}
