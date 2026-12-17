<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-brand-900 font-bold text-2xl">Kelola Aturan CF</h1>
            <p class="text-neutral-600">Hubungan penyakit dan gejala dengan nilai Certainty Factor.</p>
        </div>

        <a href="{{ route('admin.cf-rules.create') }}"
            class="px-4 py-2 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Aturan CF
        </a>
    </div>

    <div class="bg-white rounded-xl border border-brand-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-brand-200">
            <div class="relative">
                <input type="text" wire:model.live="search" placeholder="Cari penyakit atau gejala..."
                    class="w-full px-4 py-2 pl-10 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                <svg class="w-4 h-4 text-neutral-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-brand-50 border-b border-brand-200">
                    <tr>
                        <th class="px-4 py-3 font-medium text-neutral-700">Kode Penyakit</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">Nama Penyakit</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">Kode Gejala</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">Nama Gejala</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">CF Rule</th>
                        <th class="px-4 py-3 font-medium text-neutral-700 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-100">
                    @if ($rules->isEmpty())
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-neutral-500">
                                Tidak ditemukan aturan CF yang cocok.
                            </td>
                        </tr>
                    @else
                        @foreach ($rules as $rule)
                            <tr>
                                <td class="px-4 py-3 font-mono text-brand-700">{{ optional($rule->disease)->code }}</td>
                                <td class="px-4 py-3 text-neutral-700">{{ optional($rule->disease)->name }}</td>
                                <td class="px-4 py-3 font-mono text-brand-700">{{ optional($rule->symptom)->code }}</td>
                                <td class="px-4 py-3 text-neutral-700">{{ optional($rule->symptom)->name }}</td>
                                <td class="px-4 py-3 font-mono
                                    {{ $rule->cf_rule < 0 ? 'text-red-600' : 'text-brand-700' }} font-medium">
                                    {{ number_format($rule->cf_rule, 3) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($rule->is_active)
                                        <button wire:click="confirmDelete({{ $rule->id }})"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Nonaktifkan
                                        </button>
                                    @else
                                        <span class="text-neutral-400 text-sm">-</span>
                                    @endif
                                    <a href="{{ route('admin.cf-rules.edit', $rule->id) }}"
                                        class="ml-4 text-brand-700 hover:text-brand-900 text-sm font-medium">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-brand-200">
            {{ $rules->links() }}
        </div>
    </div>

    {{-- Konfirmasi nonaktifkan --}}
    @if ($deletingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-brand-200 shadow-lg p-6 w-full max-w-md">
                <h3 class="text-brand-900 font-bold text-lg mb-2">Nonaktifkan Aturan CF?</h3>
                <p class="text-neutral-600 text-sm mb-6">
                    Aturan yang dinonaktifkan tidak akan digunakan dalam konsultasi baru, tetapi histori konsultasi lama tetap aman.
                </p>
                <div class="flex gap-3">
                    <button wire:click="cancelDelete" class="px-4 py-2 border border-neutral-300 text-neutral-700 rounded-lg hover:bg-neutral-50">
                        Batal
                    </button>
                    <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Nonaktifkan
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
