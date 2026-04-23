@extends('layouts.app')

@section('title', 'Novo Evento')

@section('content')
    <div class="max-w-2xl">
        <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('events.index') }}" class="transition hover:text-violet-600">Eventos</a>
            <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="font-medium text-slate-800">Novo</span>
        </nav>

        <div class="mb-6">
            <p class="text-sm font-medium uppercase tracking-widest text-violet-600/80">Criar</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Novo evento</h1>
            <p class="mt-2 text-sm text-slate-500">Preencha os dados. A data não pode ser no passado.</p>
        </div>

        @include('partials.form-errors')

        <form action="{{ route('events.store') }}" method="POST" class="space-y-5 rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-card ring-1 ring-slate-200/30 backdrop-blur-sm sm:p-8">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Nome do evento <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Ex: Workshop de Laravel"
                       class="w-full rounded-xl border bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 shadow-inner shadow-slate-200/20 transition
                              placeholder:text-slate-400 focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                              {{ $errors->has('name') ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }}">
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Data e hora <span class="text-rose-500">*</span>
                </label>
                <input type="datetime-local" id="date" name="date" value="{{ old('date') }}"
                       class="w-full rounded-xl border bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 shadow-inner transition
                              focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                              {{ $errors->has('date') ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }}">
                @error('date')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="mb-1.5 block text-sm font-semibold text-slate-700">Local</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}"
                       placeholder="Ex: Auditório Principal, São Paulo"
                       class="w-full rounded-xl border bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 shadow-inner transition placeholder:text-slate-400
                              focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                              {{ $errors->has('location') ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }}">
                @error('location')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Descrição</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Descreva o evento, palestrantes, público-alvo…"
                          class="w-full resize-none rounded-xl border bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 shadow-inner transition placeholder:text-slate-400
                                 focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                                 {{ $errors->has('description') ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }}">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('events.index') }}"
                   class="text-center text-sm font-semibold text-slate-500 transition hover:text-slate-800 sm:text-left">Cancelar</a>
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-500 hover:to-fuchsia-500 active:scale-[0.99] sm:w-auto">
                    Criar evento
                </button>
            </div>
        </form>
    </div>
@endsection
