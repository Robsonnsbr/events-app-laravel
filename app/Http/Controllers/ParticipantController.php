<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParticipantRequest;
use App\Models\Participant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ParticipantController extends Controller
{
    public function index(): View
    {
        $participants = Participant::withCount('events')
            ->orderBy('name')
            ->paginate(15);

        return view('participants.index', compact('participants'));
    }

    public function create(): View
    {
        return view('participants.create');
    }

    public function store(StoreParticipantRequest $request): RedirectResponse
    {
        Participant::create($request->validated());

        return redirect()->route('participants.index')
            ->with('success', 'Participante cadastrado com sucesso!');
    }
}
