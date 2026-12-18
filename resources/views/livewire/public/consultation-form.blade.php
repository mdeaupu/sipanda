<div>
    <header class="mb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-[#180B36] via-[#2A1458] to-[#3B1D7A]"></div>
        <div class="relative z-10 p-6 lg:p-8 rounded-3xl text-white">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium text-violet-200 mb-4">
                Konsultasi Diagnosa
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold leading-tight mb-3">Mulai Konsultasi</h1>
            <p class="text-white/80 text-sm lg:text-base max-w-xl">
                Pilih gejala yang Anda alami dan tentukan tingkat keyakinan untuk mendapatkan indikasi awal penyakit mata menggunakan metode Certainty Factor (CF).
            </p>
            <div class="mt-6 flex items-center gap-2 text-xs text-white/70 font-medium">
                <div class="w-6 h-6 rounded-full bg-violet-400 flex items-center justify-center text-white text-[10px] font-bold">1</div>
                <div class="h-px bg-white/30 flex-1"></div>
                <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-white text-[10px] font-bold">2</div>
                <div class="h-px bg-white/30 flex-1"></div>
                <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-white text-[10px] font-bold">3</div>
                <span class="ml-1">Informasi Awal &middot; Pilih Gejala &middot; Hasil Diagnosis</span>
            </div>
        </div>
    </header>

    <div class="bg-[#F5F3FF] min-h-[600px] rounded-3xl shadow-xl overflow-hidden border border-white/50">
        <div class="lg:grid lg:grid-cols-12 lg:gap-0">
            <!-- Panel Kiri: Ringkasan tahap (ungu gelap) -->
            <div class="lg:col-span-4 bg-gradient-to-br from-[#180B36] via-[#2A1458] to-[#3B1D7A] p-6 lg:p-10 text-white relative">
                <div class="relative z-10">
                    <h2 class="text-lg font-bold mb-4">Ringkasan Konsultasi</h2>
                    <div class="space-y-5">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-violet-500 flex items-center justify-center text-white text-xs font-bold shrink-0">1</div>
                            <div>
                                <div class="text-sm font-semibold">Informasi Awal</div>
                                <p class="text-white/70 text-xs mt-0.5">Masukkan nama tampilan dan usia Anda (opsional).</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-violet-500 flex items-center justify-center text-white text-xs font-bold shrink-0">2</div>
                            <div>
                                <div class="text-sm font-semibold">Pilih Gejala</div>
                                <p class="text-white/70 text-xs mt-0.5">Pilih gejala dan tetapkan tingkat keyakinan (CF) untuk masing-masing.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-violet-500 flex items-center justify-center text-white text-xs font-bold shrink-0">3</div>
                            <div>
                                <div class="text-sm font-semibold">Hasil Diagnosis</div>
                                <p class="text-white/70 text-xs mt-0.5">Lihat ranking kemungkinan penyakit dengan perhitungan CF.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-white/20 bg-white/5 rounded-xl p-4">
                        <h3 class="text-sm font-semibold text-violet-200 mb-2">Catatan Penting</h3>
                        <p class="text-white/60 text-xs leading-relaxed">
                            SIPANDA adalah alat bantu informasi awal, bukan diagnosis klinis. Selalu konsultasikan ke tenaga medis untuk diagnosis dan penanganan yang tepat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan: Form Konsultasi (putih/soft lavender) -->
            <div class="lg:col-span-8 bg-white p-6 lg:p-10">
                @if ($errorMessage)
                    <div class="bg-red-50 border border-red-200 text-red-900 px-4 py-3 rounded-lg mb-6">
                        {{ $errorMessage }}
                    </div>
                @elseif ($successMessage)
                    <div class="bg-green-50 border border-green-200 text-green-900 px-4 py-3 rounded-lg mb-6">
                        {{ $successMessage }}
                    </div>
                @endif

                <form wire:submit.prevent="submit" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 mb-2">Nama Tampilan (Opsional)</label>
                            <input type="text" wire:model="displayName" placeholder="Masukkan nama Anda" class="w-full px-4 py-2.5 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 outline-none bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 mb-2">Usia (Opsional)</label>
                            <input type="number" wire:model="age" min="0" max="120" placeholder="Usia" class="w-full px-4 py-2.5 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 outline-none bg-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Pencarian Gejala</label>
                        <input type="text" wire:model="searchQuery" placeholder="Cari gejala..." class="w-full px-4 py-2.5 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-violet-500 outline-none bg-white">
                        <p class="text-xs text-neutral-500 mt-1">Cari berdasarkan kode, nama, atau pertanyaan gejala</p>
                    </div>

                    <div class="space-y-3" id="symptom-list">
                        @foreach ($symptoms as $symptom)
                            <div wire:key="symptom-{{ $symptom['id'] }}" class="bg-white border border-neutral-200 rounded-xl p-4 flex flex-col hover:border-violet-200 transition-colors">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h4 class="text-neutral-800 font-semibold text-sm">{{ $symptom['name'] }}</h4>
                                        <p class="text-neutral-500 text-xs">{{ $symptom['code'] }} @if($symptom['is_red_flag'])<span class="bg-amber-100 text-amber-800 text-xs px-2 py-0.5 rounded ml-2">Pemicu</span>@endif</p>
                                        <p class="text-neutral-500 text-xs mt-1">{{ $symptom['question'] }}</p>
                                    </div>
                                    @if ($symptom['is_selected'])
                                        <span class="text-violet-700 font-bold text-xs px-2 py-1 bg-violet-50 rounded">CF: {{ $symptom['cf_user'] }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between">
                                    <button
                                        type="button"
                                        wire:click="toggleSymptom({{ $symptom['id'] }})"
                                        class="flex-1 py-2 border rounded-xl text-sm font-medium transition-all {{ $symptom['is_selected'] ? 'bg-violet-700 border-violet-700 text-white' : 'bg-white border-neutral-300 text-neutral-900 hover:bg-violet-50' }}"
                                    >
                                        @if ($symptom['is_selected'])
                                            Dipilih
                                        @else
                                            Pilih
                                        @endif
                                    </button>
                                    @if ($symptom['is_selected'])
                                        <div class="bg-white border border-neutral-200 rounded-xl p-4 mt-3 shadow-sm">
                                            <h3 class="text-neutral-800 font-semibold text-sm mb-3">Tingkat keyakinan</h3>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                                                @foreach ($cfScale as $option)
                                                    <button
                                                        type="button"
                                                        wire:click="updateCfUser({{ $symptom['id'] }}, '{{ $option['value'] }}')"
                                                        wire:key="cf-{{ $symptom['id'] }}-{{ $option['value'] }}"
                                                        class="px-3 py-2 border rounded-xl text-sm font-medium transition-all {{ (float) $symptom['cf_user'] === (float) $option['value'] ? 'bg-violet-700 border-violet-700 text-white' : 'bg-white border-neutral-300 text-neutral-900 hover:border-violet-200' }}"
                                                    >
                                                        {{ $option['label'] }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                        <button type="button" wire:click="removeSymptom({{ $symptom['id'] }})" class="text-neutral-500 hover:text-violet-600 text-xs underline ml-3 mt-3">Hapus</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if (count($symptoms) === 0)
                        <div class="text-center py-8 text-neutral-500">
                            Tidak ada gejala yang cocok dengan pencarian Anda.
                        </div>
                    @endif

                    <div class="mt-2 pt-6 border-t border-neutral-100 flex flex-col sm:flex-row gap-4 justify-end">
                        <p class="text-sm text-neutral-600 sm:mt-0">
                            Gejala terpilih dengan Confidence (keyakinan) &gt; 0:
                        </p>
                        @if (count(array_filter($selectedSymptoms, fn ($v) => $v > 0.0)) === 0)
                            <p class="text-xs text-neutral-400 mb-3">Pilih minimal satu gejala dengan tingkat keyakinan lebih dari 0.0 untuk melanjutkan.</p>
                        @endif
                        <button type="submit"
                                @disabled(count(array_filter($selectedSymptoms, fn ($v) => $v > 0.0)) === 0 || $isSubmitting)
                                wire:loading.attr="disabled"
                                class="px-8 py-3 bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white text-lg font-medium rounded-xl hover:from-violet-700 hover:to-fuchsia-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex items-center justify-center gap-2 shadow-lg shadow-violet-500/25">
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
            </div>
        </div>
    </div>
</div>
