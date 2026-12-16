<x-slot>
    <div class="w-full bg-white rounded-xl border border-brand-200 shadow-sm overflow-hidden">
        <div class="bg-brand-50 px-4 py-3 border-b border-brand-200 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-brand-900 font-medium text-sm">Langkah {{ $step }} dari {{ $total }}</span>
        </div>
        <div class="px-4 py-3">
            <div class="w-full bg-brand-100 rounded-full h-2">
                <div class="bg-brand-700 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
            </div>
            <p class="text-xs text-brand-600 mt-1 text-center">{{ $percentage }}% selesai</p>
        </div>
    </div>
</x-slot>
