<?php

namespace App\Models\Internal;

use App\Models\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventParticipant extends Model
{
    protected $table = 'event_participants';

    public const STATUS_REGISTERED = 'registered';
    public const STATUS_PAID = 'paid';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_REGISTERED,
        self::STATUS_PAID,
        self::STATUS_CONFIRMED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'event_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'country',
        'status',
        'amount_paid',
        'balance_due',
        'follow_up_at',
        'internal_notes',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'balance_due' => 'decimal:2',
        'follow_up_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => self::STATUS_REGISTERED,
        'amount_paid' => 0,
        'balance_due' => 0,
    ];

    // ============================================
    // Relationships
    // ============================================

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ParticipantActivityLog::class, 'participant_id');
    }

    // ============================================
    // Accessors
    // ============================================

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        if (empty($this->phone)) {
            return null;
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', $this->phone);
        return "https://wa.me/{$cleanPhone}";
    }

    // ============================================
    // Status helpers
    // ============================================

    public function isRegistered(): bool
    {
        return $this->status === self::STATUS_REGISTERED;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }
}
