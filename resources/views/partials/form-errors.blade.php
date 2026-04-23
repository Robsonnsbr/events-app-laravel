@if($errors->any())
    <div class="mb-6 overflow-hidden rounded-2xl border border-rose-200/80 bg-gradient-to-br from-rose-50 to-red-50/80 shadow-card">
        <div class="flex items-start gap-3 px-4 py-4 sm:px-5">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-rose-900">Corrija os itens abaixo</p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-rose-800/90">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
