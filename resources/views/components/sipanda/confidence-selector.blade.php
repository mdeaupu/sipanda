<x-slot>
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-4">
        <h3 class="text-brand-900 font-semibold text-sm mb-3">{{ $label }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach ($options as $option)
                <button
                    type="button"
                    wire:click="updateCfUser({{ $symptomId }}, '{{ $option['value'] }}')"
                    class="px-3 py-2 rounded-lg border text-sm font-medium transition-all {{ $selected === $option['value'] ? 'bg-brand-700 border-brand-700 text-white' : 'bg-white border-brand-300 text-brand-900 hover:border-brand-500' }}"
                >
                    {{ $option['label'] }}
                </button>
            @endforeach
        </div>
    </div>
</x-slot>
