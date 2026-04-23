<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Events App') — {{ config('app.name', 'Events App') }}</title>
    @if($useVite ?? false)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400..700;1,14..32,400..700&display=swap" rel="stylesheet">
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                        boxShadow: {
                            glow: '0 0 0 1px rgba(124, 58, 237, 0.08), 0 4px 24px -4px rgba(124, 58, 237, 0.12)',
                            card: '0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 32px -8px rgba(15, 23, 42, 0.08)',
                        },
                    },
                },
            };
        </script>
    @endif
</head>
<body class="flex min-h-full flex-col font-sans text-slate-800 antialiased selection:bg-violet-200/60 selection:text-violet-900">

    {{-- Fundo: gradiente suave + textura de grão (SVG inline) --}}
    <div class="fixed inset-0 -z-10 bg-slate-50" aria-hidden="true"></div>
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(ellipse_120%_80%_at_50%_-30%,rgba(124,58,237,0.11),transparent_55%)]" aria-hidden="true"></div>
    <div class="fixed inset-0 -z-10 bg-[url('data:image/svg+xml,%3Csvg%20viewBox%220%200%20256%20256%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cfilter%20id%3D%22n%22%3E%3CfeTurbulence%20type%3D%22fractalNoise%22%20baseFrequency%3D%220.8%22%20numOctaves%3D%224%22%20stitchTiles%3D%22stitch%22%2F%3E%3C%2Ffilter%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20filter%3D%22url(%23n)%22%20opacity%3D%220.03%22%2F%3E%3C%2Fsvg%3E')] opacity-80" aria-hidden="true"></div>

    <nav class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/75 backdrop-blur-md supports-[backdrop-filter]:bg-white/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">
            <a href="{{ route('events.index') }}" class="group flex items-center gap-2.5 min-w-0">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 ring-1 ring-white/20 transition group-hover:shadow-lg group-hover:shadow-violet-500/30">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                <span class="truncate text-lg font-semibold tracking-tight text-slate-900 group-hover:text-violet-700 transition-colors">Events App</span>
            </a>
            <div class="flex items-center gap-1 rounded-2xl bg-slate-100/80 p-1 ring-1 ring-slate-200/60">
                <a href="{{ route('events.index') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('events.*') ? 'bg-white text-violet-700 shadow-sm ring-1 ring-slate-200/80' : 'text-slate-600 hover:text-slate-900' }}">
                    Eventos
                </a>
                <a href="{{ route('participants.index') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('participants.*') ? 'bg-white text-violet-700 shadow-sm ring-1 ring-slate-200/80' : 'text-slate-600 hover:text-slate-900' }}">
                    Participantes
                </a>
            </div>
        </div>
    </nav>

    @include('partials.flash')

    <main class="max-w-6xl mx-auto flex-1 w-full px-4 sm:px-6 py-8 sm:py-10">
        @yield('content')
    </main>

    <footer class="mt-auto border-t border-slate-200/60 bg-white/50 py-6 text-center text-xs text-slate-400">
        <p>{{ config('app.name', 'Events App') }} — organização de eventos e inscrições</p>
    </footer>

</body>
</html>
