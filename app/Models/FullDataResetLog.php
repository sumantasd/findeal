<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FullDataResetLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'operation_uid',
        'performed_by',
        'selected_categories_json',
        'affected_tables_json',
        'deleted_counts_json',
        'retained_counts_json',
        'deleted_files_count',
        'db_backup_id',
        'files_backup_id',
        'status',
        'error_message',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'selected_categories_json' => 'array',
        'affected_tables_json' => 'array',
        'deleted_counts_json' => 'array',
        'retained_counts_json' => 'array',
        'deleted_files_count' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function dbBackup()
    {
        return $this->belongsTo(SystemBackup::class, 'db_backup_id');
    }

    public function filesBackup()
    {
        return $this->belongsTo(SystemBackup::class, 'files_backup_id');
    }
}
