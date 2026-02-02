<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Internal\StoreParticipantRequest;
use App\Http\Requests\Internal\UpdateParticipantRequest;
use App\Models\Event;
use App\Models\Internal\EventParticipant;
use App\Models\Internal\ParticipantActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventParticipantController extends Controller
{
    /**
     * Display participants list for an event.
     */
    public function index(Request $request, Event $event): View
    {
        $this->authorize('viewAny', [EventParticipant::class, $event]);

        $query = $event->participants();

        // Filter by status (optional)
        if ($request->has('status') && in_array($request->status, EventParticipant::STATUSES)) {
            $query->where('status', $request->status);
        }

        // Default sort by status
        $participants = $query->orderByRaw("FIELD(status, 'registered', 'paid', 'confirmed', 'cancelled')")
            ->get();

        return view('internal.participants.index', [
            'event' => $event,
            'participants' => $participants,
            'currentStatus' => $request->status,
        ]);
    }

    /**
     * Store a new participant.
     */
    public function store(StoreParticipantRequest $request, Event $event): RedirectResponse
    {
        $this->authorize('create', [EventParticipant::class, $event]);

        $validated = $request->validated();
        $validated['event_id'] = $event->id;

        $participant = EventParticipant::create($validated);

        // Log initial status
        ParticipantActivityLog::logStatusChange(
            $participant,
            '',
            $participant->status
        );

        // Log initial amounts if set
        if ($participant->amount_paid > 0 || $participant->balance_due > 0) {
            ParticipantActivityLog::logAmountUpdate(
                $participant,
                ['amount_paid' => 0, 'balance_due' => 0],
                ['amount_paid' => $participant->amount_paid, 'balance_due' => $participant->balance_due]
            );
        }

        // Log follow_up_at if set
        if ($participant->follow_up_at) {
            ParticipantActivityLog::logFollowUpUpdate(
                $participant,
                null,
                $participant->follow_up_at->toDateTimeString()
            );
        }

        return redirect()
            ->route('internal.participants.index', $event)
            ->with('success', 'Participant created.');
    }

    /**
     * Show a single participant.
     */
    public function show(Event $event, EventParticipant $participant): View
    {
        $this->assertParticipantBelongsToEvent($event, $participant);
        $this->authorize('view', $participant);

        $participant->load('activityLogs');

        return view('internal.participants.show', [
            'event' => $event,
            'participant' => $participant,
        ]);
    }

    /**
     * Update a participant.
     */
    public function update(UpdateParticipantRequest $request, Event $event, EventParticipant $participant): RedirectResponse
    {
        $this->assertParticipantBelongsToEvent($event, $participant);
        $this->authorize('update', $participant);

        $validated = $request->validated();

        // Capture before values for logging
        $beforeStatus = $participant->status;
        $beforeAmounts = [
            'amount_paid' => $participant->amount_paid,
            'balance_due' => $participant->balance_due,
        ];
        $beforeFollowUp = $participant->follow_up_at?->toDateTimeString();

        // Update participant
        $participant->update($validated);

        // Log status change if changed
        if ($beforeStatus !== $participant->status) {
            ParticipantActivityLog::logStatusChange(
                $participant,
                $beforeStatus,
                $participant->status
            );
        }

        // Log amount change if changed
        $afterAmounts = [
            'amount_paid' => $participant->amount_paid,
            'balance_due' => $participant->balance_due,
        ];
        if ($beforeAmounts != $afterAmounts) {
            ParticipantActivityLog::logAmountUpdate(
                $participant,
                $beforeAmounts,
                $afterAmounts
            );
        }

        // Log follow_up change if changed
        $afterFollowUp = $participant->follow_up_at?->toDateTimeString();
        if ($beforeFollowUp !== $afterFollowUp) {
            ParticipantActivityLog::logFollowUpUpdate(
                $participant,
                $beforeFollowUp,
                $afterFollowUp
            );
        }

        return redirect()
            ->route('internal.participants.index', $event)
            ->with('success', 'Participant updated.');
    }

    /**
     * Delete a participant.
     */
    public function destroy(Event $event, EventParticipant $participant): RedirectResponse
    {
        $this->assertParticipantBelongsToEvent($event, $participant);
        $this->authorize('delete', $participant);

        $participant->delete();

        return redirect()
            ->route('internal.participants.index', $event)
            ->with('success', 'Participant deleted.');
    }

    /**
     * Ensure participant belongs to the event in the URL.
     * Prevents accessing participant from Event A via Event B's URL.
     */
    private function assertParticipantBelongsToEvent(Event $event, EventParticipant $participant): void
    {
        if ($participant->event_id !== $event->id) {
            abort(404);
        }
    }
}
