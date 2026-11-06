<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataExport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'format',
        'filters',
        'filename',
        'file_path',
        'row_count',
        'file_size_bytes',
        'status',
    ];

    protected $casts = [
        'filters' => 'array',
        'row_count' => 'integer',
        'file_size_bytes' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size_bytes;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 2) . ' MB';
    }
}

