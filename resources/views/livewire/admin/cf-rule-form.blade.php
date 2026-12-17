<div>
    <div class="mb-6">
        <h1 class="text-brand-900 font-bold text-2xl">{{ $isEdit ? 'Edit' : 'Tambah' }} Aturan CF</h1>
        <p class="text-neutral-600">
            {{ $isEdit ? 'Ubah nilai Certainty Factor antara penyakit dan gejala.' : 'Tambah aturan CF baru.' }}
        </p>
    </div>

    <form wire:submit.prevent="save" class="bg-white rounded-xl border border-brand-200 shadow-sm p-6 max-w-2xl">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Penyakit <span class="text-red-600">*</span></label>
                <select wire:model="diseaseId"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                    <option value="">Pilih penyakit</option>
                    @foreach ($diseases as $disease)
                        <option value="{{ $disease->id }}">{{ $disease->code }} - {{ $disease->name }}</option>
                    @endforeach
                </select>
                @error('diseaseId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Gejala <span class="text-red-600">*</span></label>
                <select wire:model="symptomId"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                    <option value="">Pilih gejala</option>
                    @foreach ($symptoms as $symptom)
                        <option value="{{ $symptom->id }}">{{ $symptom->code }} - {{ $symptom->name }}</option>
                    @endforeach
                </select>
                @error('symptomId') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Nilai CF Rule <span class="text-red-600">*</span></label>
                <input type="number" step="0.001" min="-1" max="1" wire:model="cfRule"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="-1.0 s.d. 1.0">
                <p class="text-xs text-neutral-500 mt-1">Nilai negatif menunjukkan gejala menolak diagnosis.</p>
                @error('cfRule') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Catatan Sumber</label>
                <input type="text" wire:model="sourceNote" maxlength="255"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Contoh: 051216_UPDATE_RULEBASE">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" wire:model="isActive" class="rounded text-brand-600 focus:ring-brand-500">
                <label class="text-sm font-medium text-neutral-700">Aktif</label>
            </div>

            @if ($isEdit && $rule)
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-lg text-sm">
                    <strong>Catatan:</strong> Mengubah CF Rule akan berlaku untuk konsultasi baru. Hasil konsultasi yang sudah tersimpan tidak akan berubah karena menggunakan snapshot.
                </div>
            @endif
        </div>

        <div class="mt-8 pt-6 border-t border-brand-100 flex justify-end gap-3">
            <a href="{{ route('admin.cf-rules.index') }}"
                class="px-4 py-2 border border-neutral-300 text-neutral-700 rounded-lg hover:bg-neutral-50 text-sm font-medium">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2 bg-brand-700 text-white rounded-lg hover:bg-brand-800 transition-colors text-sm font-medium">
                {{ $isEdit ? 'Perbarui' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
