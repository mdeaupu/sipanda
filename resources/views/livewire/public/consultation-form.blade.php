<div>
    <x-sipanda.public-navbar />
    <span class="text-xs text-brand-300">Confidence</span>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <x-sipanda.consultation-progress :step="1" :total="3" :percentage="33" />
        </div>

        @if ($errorMessage)
            <div class="bg-red-50 border border-red-200 text-red-900 px-4 py-3 rounded-lg mb-6">
                {{ $errorMessage }}
            </div>
        @endif

        @if ($successMessage)
            <div class="bg-green-50 border border-green-200 text-green-900 px-4 py-3 rounded-lg mb-6">
                {{ $successMessage }}
            </div>
        @endif

        <form wire:submit.prevent="submit" class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
            <div class="mb-6">
                <label class="block text-sm font-medium text-neutral-700 mb-2">Nama Tampilan (Opsional)</label>
                <input type="text" wire:model="displayName" placeholder="Masukkan nama Anda" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-neutral-700 mb-2">Usia (Opsional)</label>
                <input type="number" wire:model="age" min="0" max="120" placeholder="Usia" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-neutral-700 mb-2">Pencarian Gejala</label>
                <input type="text" wire:model="searchQuery" placeholder="Cari gejala..." class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                <p class="text-xs text-neutral-500 mt-1">Cari berdasarkan kode, nama, atau pertanyaan gejala</p>
            </div>

            <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                @foreach ($symptoms as $symptom)
                    <x-sipanda.symptom-selector :symptom="$symptom" :options="$cfScale" />
                @endforeach
            </div>

            @if (count($symptoms) === 0)
                <div class="text-center py-8 text-neutral-500">
                    Tidak ada gejala yang cocok dengan pencarian Anda.
                </div>
            @endif

            <div class="mt-8 pt-6 border-t border-brand-100 flex flex-col sm:flex-row gap-4 justify-end">
                <p class="text-sm text-neutral-600 sm:mt-0">
                    Gejala terpilih dengan Confidence (keyakinan) &gt; 0:
                </p>
                <button type="submit"
                        disabled="{{ count(array_filter($selectedSymptoms, fn ($v) => $v > 0.0)) === 0 }}"
                        class="px-8 py-3 bg-brand-700 text-white text-lg font-medium rounded-xl hover:bg-brand-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center gap-2"
                        {{ $isSubmitting ? 'disabled' : '' }}>
                    @if ($isSubmitting)
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    @else
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Lihat Hasil Konsultasi
                    @endif
                </button>
            </div>
        </form>
    </main>
</div>
