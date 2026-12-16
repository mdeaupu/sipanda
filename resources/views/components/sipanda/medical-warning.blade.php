<div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-lg text-sm flex items-start gap-3">
    <svg class="w-5 h-5 shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
    </svg>
    <div>
        @foreach ($warnings as $warning)
            <div class="mb-2 last:mb-0">
                <p class="font-semibold">{{ $warning['disease_name'] ?? $warning['disease_code'] ?: 'Peringatan' }}</p>
                <p class="text-xs">{{ $warning['warning'] }}</p>
            </div>
        @endforeach
    </div>
</div>
