<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'application_status_history';

    protected $fillable = ['application_id', 'from_status', 'to_status', 'remarks', 'updated_by'];

    public function application()
    {
        return $this->belongsTo(LoanApplication::class, 'application_id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getOldStatusAttribute()
    {
        return $this->attributes['from_status'] ?? null;
    }

    public function getNewStatusAttribute()
    {
        return $this->attributes['to_status'] ?? null;
    }
}
