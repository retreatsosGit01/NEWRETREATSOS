<?php

namespace App\Policies\Internal;

use App\Models\Event;
use App\Models\Internal\EventParticipant;
use App\Models\User;

class EventParticipantPolicy
{
    /**
     * Check if user owns the event.
     * This is the single source of truth for all authorization.
     */
    private function ownsEvent(User $user, Event $event): bool
    {
        return $event->user_id === $user->id;
    }

    /**
     * Determine if user can view participants list for an event.
     */
    public function viewAny(User $user, Event $event): bool
    {
        return $this->ownsEvent($user, $event);
    }

    /**
     * Determine if user can view a specific participant.
     */
    public function view(User $user, EventParticipant $participant): bool
    {
        return $this->ownsEvent($user, $participant->event);
    }

    /**
     * Determine if user can create participants in an event.
     */
    public function create(User $user, Event $event): bool
    {
        return $this->ownsEvent($user, $event);
    }

    /**
     * Determine if user can update a participant.
     */
    public function update(User $user, EventParticipant $participant): bool
    {
        return $this->ownsEvent($user, $participant->event);
    }

    /**
     * Determine if user can delete a participant.
     */
    public function delete(User $user, EventParticipant $participant): bool
    {
        return $this->ownsEvent($user, $participant->event);
    }
}
