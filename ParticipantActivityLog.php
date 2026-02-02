<?php

namespace App\Models\Internal;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipantActivityLog extends Model
{
    protected $table = 'participant_activity_log';

    public $timestamps = false;

    public const ACTION_STATUS_CHANGED = 'status_changed';
    public const ACTION_AMOUNT_UPDATED = 'amount_updated';
    public const ACTION_FOLLOW_UP_UPDATED = 'follow_up_updated';

    protected $fillable = [
        'participant_id',
        'action',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    // ============================================
    // Relationships
    // ============================================

    public function participant(): BelongsTo
    {
        return $this->belongsTo(EventParticipant::class, 'participant_id');
    }

    // ============================================
    // Factory methods for logging
    // ============================================

    public static function logStatusChange(EventParticipant $participant, string $before, string $after): self
    {
        return self::create([
            'participant_id' => $participant->id,
            'action' => self::ACTION_STATUS_CHANGED,
            'meta' => [
                'before' => $before,
                'after' => $after,
            ],
            'created_at' => now(),
        ]);
    }

    public static function logAmountUpdate(
        EventParticipant $participant,
        array $before,
        array $after
    ): self {
        return self::create([
            'participant_id' => $participant->id,
            'action' => self::ACTION_AMOUNT_UPDATED,
            'meta' => [
                'before' => $before,
                'after' => $after,
            ],
            'created_at' => now(),
        ]);
    }

    public static function logFollowUpUpdate(EventParticipant $participant, ?string $before, ?string $after): self
    {
        return self::create([
            'participant_id' => $participant->id,
            'action' => self::ACTION_FOLLOW_UP_UPDATED,
            'meta' => [
                'before' => $before,
                'after' => $after,
            ],
            'created_at' => now(),
        ]);
    }
}
