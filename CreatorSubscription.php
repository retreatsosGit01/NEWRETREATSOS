<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan',
        'status',
        'trial_ends_at',
        'expires_at',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // ========================================
    // Relationships
    // ========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ========================================
    // Status Checks — Single Source of Truth
    // ========================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isTrial(): bool
    {
        return $this->status === 'trial';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    /**
     * Can this subscription access protected features?
     * Only 'active' status grants access.
     * Trial users have access until trial expires.
     */
    public function hasAccess(): bool
    {
        if ($this->isActive()) {
            return true;
        }

        if ($this->isTrial() && $this->trial_ends_at && $this->trial_ends_at->isFuture()) {
            return true;
        }

        return false;
    }

    /**
     * Can this subscription perform write operations?
     * Same as hasAccess — no separate read/write logic.
     */
    public function canOperate(): bool
    {
        return $this->hasAccess();
    }

    // ========================================
    // Trial Management
    // ========================================

    /**
     * Check if trial has ended (time-based, not status-based)
     */
    public function trialHasEnded(): bool
    {
        if (!$this->trial_ends_at) {
            return false;
        }

        return $this->trial_ends_at->isPast();
    }

    /**
     * Expire the subscription. No conditions. No mercy.
     */
    public function expire(): void
    {
        $this->status = 'expired';
        $this->plan = 'free';
        $this->save();
    }

    // ========================================
    // Factory Methods
    // ========================================

    /**
     * Create a new trial subscription for a user.
     * Trial is 14 days. One time only.
     */
    public static function createTrialFor(User $user): self
    {
        return self::create([
            'user_id' => $user->id,
            'plan' => 'free',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'expires_at' => null,
        ]);
    }
}
