@extends('layouts.guest-minimal')
@section('code', '500')
@section('content')
    <div class="rounded-3xl border border-slate-200/80 bg-white/90 px-10 py-12 text-center shadow-xl shadow-slate-200/40 ring-1 ring-slate-200/50 backdrop-blur-sm sm:px-14">
        <p class="text-7xl font-black tabular-nums text-transparent bg-clip-text bg-gradient-to-r from-rose-500 to-orange-500">500</p>
        <h1 class="mt-2 text-lg font-bold text-slate-900 sm:text-xl">Erro no servidor</h1>
        <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-500">Tente de novo em instantes. Se continuar, avise o suporte.</p>
        <a href="{{ url('/') }}"
           class="mt-8 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-500 hover:to-fuchsia-500">
            Voltar ao início
        </a>
    </div>
@endsection
