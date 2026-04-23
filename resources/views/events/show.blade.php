@extends('layouts.app')

@section('title', $event->name)

@section('content')
    <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('events.index') }}" class="transition hover:text-violet-600">Eventos</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="line-clamp-1 font-medium text-slate-800">{{ $event->name }}</span>
    </nav>

    <div class="grid gap-6 lg:grid-cols-3">

        <div class="space-y-6 lg:col-span-2">
            <article class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card ring-1 ring-slate-200/30">
                <div class="bg-gradient-to-br from-violet-600 via-violet-600 to-fuchsia-600 px-6 py-6 text-white sm:px-8 sm:py-7">
                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-100/90">Evento</p>
                    <h1 class="mt-1 text-2xl font-bold leading-tight tracking-tight sm:text-3xl">{{ $event->name }}</h1>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-medium text-white/95 backdrop-blur-sm">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $event->date->format('d/m/Y \à\s H:i') }}
                        </span>
                        @if($event->location)
                            <span class="inline-flex max-w-full items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-medium text-white/95 backdrop-blur-sm">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-medium text-white/95">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                            </svg>
                            {{ $event->participants->count() }} {{ Str::plural('participante', $event->participants->count()) }}
                        </span>
                    </div>
                </div>
                @if($event->description)
                    <div class="px-6 py-5 sm:px-8 sm:py-6">
                        <p class="whitespace-pre-wrap text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>
                    </div>
                @endif
            </article>

            <section class="rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-card ring-1 ring-slate-200/30 sm:p-7">
                <h2 class="text-lg font-bold text-slate-900">Inscritos</h2>
                <p class="mt-0.5 text-sm text-slate-500">Quem participa deste evento</p>

                @if($event->participants->isEmpty())
                    <div class="mt-8 flex flex-col items-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-10 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-200/80 text-slate-400">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-slate-600">Ninguém inscrito ainda</p>
                        <p class="mt-0.5 text-xs text-slate-400">Use o painel ao lado para vincular participantes</p>
                    </div>
                @else
                    <ul class="mt-5 divide-y divide-slate-100">
                        @foreach($event->participants as $participant)
                            <li class="flex items-center gap-3 py-3.5 first:pt-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-sm font-bold text-white shadow-md shadow-violet-500/25">
                                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-slate-900">{{ $participant->name }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ $participant->email }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <div class="space-y-4">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card ring-1 ring-slate-200/30">
                <h2 class="text-lg font-bold text-slate-900">Adicionar inscrição</h2>
                <p class="mt-1 text-sm text-slate-500">Vincule um participante que já exista no sistema.</p>

                @if($availableParticipants->isEmpty())
                    <div class="mt-6 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-6 text-center">
                        <p class="text-sm font-medium text-slate-600">Todos já estão inscritos</p>
                        <a href="{{ route('participants.create') }}"
                           class="mt-2 inline-block text-sm font-semibold text-violet-600 hover:text-violet-500">
                            Cadastrar novo participante
                        </a>
                    </div>
                @else
                    @include('partials.form-errors')

                    <form action="{{ route('events.participants.store', $event) }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label for="participant_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Participante</label>
                            <div class="relative">
                                <select id="participant_id" name="participant_id"
                                        class="w-full appearance-none rounded-xl border bg-slate-50/50 py-2.5 pl-3.5 pr-9 text-sm font-medium text-slate-800 shadow-inner transition
                                               focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                                               {{ $errors->has('participant_id') ? 'border-rose-300' : 'border-slate-200' }}">
                                    <option value="">Escolher na lista…</option>
                                    @foreach($availableParticipants as $participant)
                                        <option value="{{ $participant->id }}" {{ old('participant_id') == $participant->id ? 'selected' : '' }}>
                                            {{ $participant->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">▾</span>
                            </div>
                            @error('participant_id')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 py-2.5 text-sm font-semibold text-white shadow-md shadow-violet-500/25 transition hover:from-violet-500 hover:to-fuchsia-500 active:scale-[0.99]">
                            Inscrever no evento
                        </button>
                    </form>
                @endif

                <a href="{{ route('participants.create') }}"
                   class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50/80 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-violet-200 hover:bg-violet-50/50 hover:text-violet-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Novo participante
                </a>
            </div>
        </div>

    </div>
@endsection
