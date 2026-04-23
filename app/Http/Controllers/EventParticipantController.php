<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachParticipantRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;

class EventParticipantController extends Controller
{
    public function store(AttachParticipantRequest $request, Event $event): RedirectResponse
    {
        $participantId = (int) $request->validated('participant_id');

        if ($event->participants()->where('participants.id', $participantId)->exists()) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Este participante já está inscrito neste evento.');
        }

        $event->participants()->syncWithoutDetaching([$participantId]);

        return redirect()->route('events.show', $event)
            ->with('success', 'Participante vinculado com sucesso!');
    }
}
