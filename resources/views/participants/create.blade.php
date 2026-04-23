@extends('layouts.app')

@section('title', 'Novo Participante')

@section('content')
    <div class="max-w-2xl">
        <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('participants.index') }}" class="transition hover:text-violet-600">Participantes</a>
            <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="font-medium text-slate-800">Novo</span>
        </nav>

        <div class="mb-6">
            <p class="text-sm font-medium uppercase tracking-widest text-violet-600/80">Cadastro</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Novo participante</h1>
            <p class="mt-2 text-sm text-slate-500">O e-mail deve ser único no sistema.</p>
        </div>

        @include('partials.form-errors')

        <form action="{{ route('participants.store') }}" method="POST" class="space-y-5 rounded-3xl border border-slate-200/80 bg-white/90 p-6 shadow-card ring-1 ring-slate-200/30 backdrop-blur-sm sm:p-8">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Nome completo <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Ex: João Silva"
                       class="w-full rounded-xl border bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 shadow-inner transition placeholder:text-slate-400
                              focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                              {{ $errors->has('name') ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }}">
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                    E-mail <span class="text-rose-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="joao@exemplo.com"
                       class="w-full rounded-xl border bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 shadow-inner transition placeholder:text-slate-400
                              focus:border-violet-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30
                              {{ $errors->has('email') ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }}">
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('participants.index') }}"
                   class="text-center text-sm font-semibold text-slate-500 transition hover:text-slate-800 sm:text-left">Cancelar</a>
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-500 hover:to-fuchsia-500 active:scale-[0.99] sm:w-auto">
                    Cadastrar
                </button>
            </div>
        </form>
    </div>
@endsection
