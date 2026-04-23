@extends('layouts.app')

@section('title', 'Eventos')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-8">
        <div>
            <p class="text-sm font-medium uppercase tracking-widest text-violet-600/80">Agenda</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Eventos</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $events->total() }} {{ Str::plural('evento', $events->total()) }} cadastrado{{ $events->total() !== 1 ? 's' : '' }}</p>
        </div>
        <a href="{{ route('events.create') }}"
           class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 transition duration-200 hover:from-violet-500 hover:to-fuchsia-500 hover:shadow-xl hover:shadow-violet-500/35 active:scale-[0.98]">
            <svg class="h-4 w-4 transition group-hover:rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Novo evento
        </a>
    </div>

    @if($events->isEmpty())
        <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white/80 px-8 py-20 text-center shadow-card backdrop-blur-sm">
            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-violet-200/30 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-8 -left-8 h-40 w-40 rounded-full bg-fuchsia-200/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-100 to-fuchsia-100 text-violet-600 ring-1 ring-violet-200/50">
                <svg class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="relative mt-6 text-lg font-semibold text-slate-800">Nenhum evento ainda</h2>
            <p class="relative mt-1.5 text-sm text-slate-500 max-w-sm mx-auto">Crie o primeiro evento e comece a convidar participantes.</p>
            <a href="{{ route('events.create') }}"
               class="relative mt-8 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-lg transition hover:bg-slate-800 active:scale-[0.98]">
                Criar primeiro evento
            </a>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($events as $event)
                <a href="{{ route('events.show', $event) }}"
                   class="group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 p-5 shadow-card ring-1 ring-slate-200/30 transition duration-300 hover:-translate-y-1 hover:border-violet-200/80 hover:shadow-xl hover:shadow-violet-500/10">
                    <div class="absolute right-0 top-0 h-24 w-24 translate-x-8 -translate-y-8 rounded-full bg-violet-100/50 opacity-0 blur-2xl transition group-hover:opacity-100" aria-hidden="true"></div>
                    <div class="mb-3 flex items-start justify-between">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700 ring-1 ring-violet-100">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                            </svg>
                            {{ $event->participants_count }} {{ Str::plural('participante', $event->participants_count) }}
                        </span>
                        <span class="rounded-md bg-slate-100/90 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Ver</span>
                    </div>
                    <h2 class="line-clamp-2 text-base font-bold leading-snug text-slate-900 group-hover:text-violet-800">
                        {{ $event->name }}
                    </h2>
                    @if($event->description)
                        <p class="mb-3 mt-1.5 line-clamp-2 text-sm text-slate-500">{{ $event->description }}</p>
                    @endif
                    <div class="mt-auto space-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-500">
                        <div class="flex items-center gap-2">
                            <span class="flex h-6 w-6 items-center justify-center rounded-md bg-slate-100 text-slate-500">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            {{ $event->date->format('d/m/Y \à\s H:i') }}
                        </div>
                        @if($event->location)
                            <div class="flex items-center gap-2">
                                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-slate-100 text-slate-500">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </span>
                                <span class="line-clamp-1">{{ $event->location }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if($events->hasPages())
            <div class="mt-8">
                {{ $events->links() }}
            </div>
        @endif
    @endif
@endsection
