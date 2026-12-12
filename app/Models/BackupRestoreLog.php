<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupRestoreLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'backup_id',
        'restore_type',
        'pre_restore_backup_id',
        'status',
        'summary',
        'error_message',
        'performed_by',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function backup()
    {
        return $this->belongsTo(SystemBackup::class, 'backup_id');
    }

    public function preRestoreBackup()
    {
        return $this->belongsTo(SystemBackup::class, 'pre_restore_backup_id');
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
