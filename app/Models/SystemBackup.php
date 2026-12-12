<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemBackup extends Model
{
    use HasFactory;

    protected $table = 'system_backups';

    protected $fillable = [
        'backup_name',
        'backup_type',
        'file_path',
        'file_size_bytes',
        'checksum_sha256',
        'status',
        'is_verified',
        'verification_notes',
        'manifest_json',
        'excluded_items_json',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'file_size_bytes' => 'integer',
        'is_verified' => 'boolean',
        'manifest_json' => 'array',
        'excluded_items_json' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size_bytes;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}

