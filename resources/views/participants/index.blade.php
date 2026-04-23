@extends('layouts.app')

@section('title', 'Participantes')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-8">
        <div>
            <p class="text-sm font-medium uppercase tracking-widest text-violet-600/80">Pessoas</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Participantes</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $participants->total() }} {{ Str::plural('cadastro', $participants->total()) }} na base</p>
        </div>
        <a href="{{ route('participants.create') }}"
           class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/30 transition duration-200 hover:from-violet-500 hover:to-fuchsia-500 hover:shadow-xl active:scale-[0.98]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Novo participante
        </a>
    </div>

    @if($participants->isEmpty())
        <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white/80 px-8 py-20 text-center shadow-card backdrop-blur-sm">
            <div class="pointer-events-none absolute -right-20 top-0 h-56 w-56 rounded-full bg-fuchsia-100/50 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-100 to-fuchsia-100 text-violet-600 ring-1 ring-violet-200/50">
                <svg class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                </svg>
            </div>
            <h2 class="relative mt-6 text-lg font-semibold text-slate-800">Nenhum participante</h2>
            <p class="relative mt-1.5 text-sm text-slate-500 max-w-sm mx-auto">Cadastre pessoas para depois inscrever nos eventos.</p>
            <a href="{{ route('participants.create') }}"
               class="relative mt-8 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-lg transition hover:bg-slate-800 active:scale-[0.98]">
                Cadastrar primeiro participante
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/95 shadow-card ring-1 ring-slate-200/30">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-50 to-slate-100/80">
                            <th class="px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 sm:px-6">Participante</th>
                            <th class="hidden px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 sm:table-cell sm:px-6">E-mail</th>
                            <th class="hidden px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 md:table-cell sm:px-6">Eventos</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($participants as $participant)
                            <tr class="group transition hover:bg-violet-50/40">
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-600 to-slate-800 text-sm font-bold text-white shadow-sm">
                                            {{ strtoupper(substr($participant->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="font-semibold text-slate-900 group-hover:text-violet-900">{{ $participant->name }}</p>
                                            <p class="text-xs text-slate-500 sm:hidden">{{ $participant->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden text-slate-600 sm:table-cell sm:px-6">
                                    <span class="text-sm">{{ $participant->email }}</span>
                                </td>
                                <td class="hidden md:table-cell sm:px-6">
                                    <span class="inline-flex items-center rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-800 ring-1 ring-violet-100">
                                        {{ $participant->events_count }} {{ Str::plural('evento', $participant->events_count) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($participants->hasPages())
            <div class="mt-8">
                {{ $participants->links() }}
            </div>
        @endif
    @endif
@endsection
