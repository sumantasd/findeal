<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusChangeHistory extends Model
{
    use HasFactory;

    protected $table = 'status_change_histories';

    protected $fillable = [
        'record_type',
        'record_id',
        'reference_no',
        'module',
        'previous_status',
        'new_status',
        'changed_by',
        'user_role',
        'change_reason',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Record a new status transition atomically.
     */
    public static function recordTransition(
        string $recordType,
        int $recordId,
        string $newStatus,
        ?string $previousStatus = null,
        ?string $referenceNo = null,
        string $module = 'general',
        ?int $userId = null,
        ?string $reason = null,
        array $metadata = []
    ): self {
        $user = $userId ? User::find($userId) : auth()->user();

        return self::create([
            'record_type' => $recordType,
            'record_id' => $recordId,
            'reference_no' => $referenceNo,
            'module' => $module,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => $user?->id,
            'user_role' => $user?->role ?? 'system',
            'change_reason' => $reason,
            'metadata' => $metadata,
        ]);
    }
}

