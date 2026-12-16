<div class="bg-amber-50 border border-amber-200 text-amber-900 px-6 py-4 rounded-xl text-sm flex items-start gap-3">
    <svg class="w-5 h-5 shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
    </svg>
    <div>
        <p class="font-semibold">Penting:</p>
        <p>{{ isset($children) ? $children : '' }}</p>
    </div>
</div>
