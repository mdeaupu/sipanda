<div>
    <div class="mb-6">
        <h1 class="text-brand-900 font-bold text-2xl">{{ $isEdit ? 'Edit' : 'Tambah' }} Penyakit</h1>
        <p class="text-neutral-600">
            {{ $isEdit ? 'Ubah data master penyakit.' : 'Tambah penyakit baru ke knowledge base.' }}
        </p>
    </div>

    <form wire:submit.prevent="save" class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Kode Penyakit <span class="text-red-600">*</span></label>
                <input type="text" wire:model="code" maxlength="10"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Contoh: P01">
                @error('code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Nama Penyakit <span class="text-red-600">*</span></label>
                <input type="text" wire:model="name" maxlength="180"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Contoh: Selulitis Orbitalis">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Bagian Tubuh yang Terdampak</label>
                <input type="text" wire:model="affectedPart" maxlength="500"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Contoh: Kelopak mata, bola mata">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Penyebab</label>
                <textarea wire:model="causes" rows="3"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Deskripsi penyebab penyakit"></textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Deskripsi</label>
                <textarea wire:model="description" rows="3"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Deskripsi singkat mengenai penyakit"></textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Penanganan Umum</label>
                <textarea wire:model="generalHandling" rows="3"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    placeholder="Rekomendasi penanganan awal"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-1">Tingkat Urgensi</label>
                <select wire:model="urgencyLevel"
                    class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                    <option value="">Pilih tingkat urgensi</option>
                    <option value="rendu">Rendu</option>
                    <option value="sedang">Sedang</option>
                    <option value="tinggi">Tinggi</option>
                </select>
                @error('urgencyLevel') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="isRedFlag" class="rounded text-brand-600 focus:ring-brand-500">
                    <span class="text-sm font-medium text-neutral-700">Pemicu tanda bahaya (red flag)</span>
                </label>
            </div>

            <div class="sm:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="isActive" class="rounded text-brand-600 focus:ring-brand-500">
                    <span class="text-sm font-medium text-neutral-700">Aktif</span>
                </label>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-brand-100 flex justify-end gap-3">
            <a href="{{ route('admin.diseases.index') }}"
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
