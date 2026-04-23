@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4800)"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200/80 bg-gradient-to-r from-emerald-50/95 to-teal-50/90 px-4 py-3.5 text-sm text-emerald-900 shadow-glow sm:items-center sm:px-5">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </span>
            <span class="font-medium leading-relaxed pt-0.5 sm:pt-0">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4"
         x-data="{ show: true }" x-show="show">
        <div class="flex items-start gap-3 rounded-2xl border border-rose-200/90 bg-gradient-to-r from-rose-50/95 to-red-50/90 px-4 py-3.5 text-sm text-rose-900 shadow-glow sm:items-center sm:px-5">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-500/15 text-rose-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </span>
            <span class="font-medium leading-relaxed pt-0.5 sm:pt-0">{{ session('error') }}</span>
        </div>
    </div>
@endif
