<x-slot>
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-4 flex flex-col">
        <span class="text-xs text-brand-300">Confidence</span>
        <div class="flex justify-between items-start mb-3">
            <div>
                <h4 class="text-brand-900 font-semibold text-sm">{{ $symptom['name'] }}</h4>
                <p class="text-brand-600 text-xs">{{ $symptom['code'] }} @if($symptom['is_red_flag'])<span class="bg-amber-100 text-amber-800 text-xs px-2 py-0.5 rounded ml-2">Pemicu</span>@endif</p>
                <p class="text-neutral-600 text-xs mt-1">{{ $symptom['question'] }}</p>
            </div>
            @if ($symptom['is_selected'])
                <span class="text-brand-700 font-bold text-xs px-2 py-1 bg-brand-50 rounded">CF: {{ $symptom['cf_user'] }}</span>
            @endif
        </div>
        <div class="flex items-center justify-between">
            <button
                wire:click="toggleSymptom({{ $symptom['id'] }})"
                class="flex-1 py-2 border rounded-lg text-sm font-medium transition-all {{ $symptom['is_selected'] ? 'bg-brand-700 border-brand-700 text-white' : 'bg-white border-brand-300 text-brand-900 hover:bg-brand-50' }}"
            >
                @if ($symptom['is_selected'])
                    Dipilih
                @else
                    Pilih
                @endif
            </button>
            @if ($symptom['is_selected'])
                <x-sipanda.confidence-selector :label="'Tingkat keyakinan'" :options="$options" :symptomId="$symptom['id']" :selected="$symptom['cf_user']" />
                <button wire:click="removeSymptom({{ $symptom['id'] }})" class="text-brand-600 hover:text-brand-800 text-xs underline ml-3">Hapus</button>
            @endif
        </div>
    </div>
</x-slot>
