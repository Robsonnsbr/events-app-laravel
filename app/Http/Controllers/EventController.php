<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount('participants')
            ->orderBy('date')
            ->paginate(15);

        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated());

        return redirect()->route('events.show', $event)
            ->with('success', 'Evento criado com sucesso!');
    }

    public function show(Event $event): View
    {
        $event->load('participants');

        $availableParticipants = Participant::whereDoesntHave(
            'events',
            fn ($q) => $q->whereKey($event->id)
        )->select('id', 'name')->orderBy('name')->get();

        return view('events.show', compact('event', 'availableParticipants'));
    }
}
