<div>
    <div class="mb-6">
        <h1 class="text-brand-900 font-bold text-2xl">Riwayat Konsultasi</h1>
        <p class="text-neutral-600">Daftar konsultasi yang telah diselesaikan dengan snapshot hasil diagnosis.</p>
    </div>

    <div class="bg-white rounded-xl border border-brand-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-brand-200">
            <div class="relative">
                <input type="text" wire:model.live="search" placeholder="Cari public ID atau nama tampilan..."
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
                        <th class="px-4 py-3 font-medium text-neutral-700">Public ID</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">Nama Tampilan</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">Waktu Konsultasi</th>
                        <th class="px-4 py-3 font-medium text-neutral-700 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-100">
                    @if ($consultations->isEmpty())
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-neutral-500">
                                Tidak ditemukan riwayat konsultasi.
                            </td>
                        </tr>
                    @else
                        @foreach ($consultations as $consultation)
                            <tr>
                                <td class="px-4 py-3 font-mono text-brand-700">{{ $consultation->public_id }}</td>
                                <td class="px-4 py-3 text-neutral-700">{{ $consultation->display_name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-700">{{ $consultation->consulted_at ? $consultation->consulted_at->format('d M Y H:i') : '-' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.consultations.show', $consultation->public_id) }}"
                                        class="text-brand-700 hover:text-brand-900 text-sm font-medium">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-brand-200">
            {{ $consultations->links() }}
        </div>
    </div>
</div>
