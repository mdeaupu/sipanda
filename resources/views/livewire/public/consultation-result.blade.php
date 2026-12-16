<div>
    @if (! $isValidToken)
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white rounded-xl border border-red-200 shadow-sm p-8 text-center">
                <svg class="w-12 h-12 text-red-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <h2 class="text-brand-900 font-bold text-xl mb-2">Akses Tidak Diizinkan</h2>
                <p class="text-neutral-600 mb-6">{{ $errorMessage }}</p>
                <a href="/konsultasi" class="px-6 py-3 bg-brand-700 text-white font-medium rounded-xl hover:bg-brand-800 transition-colors">
                    Kembali ke Form Konsultasi
                </a>
            </div>
        </div>
    @else
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h1 class="text-brand-900 font-bold text-2xl">Hasil Konsultasi</h1>
                <p class="text-neutral-600">Berikut adalah rincian perhitungan Certainty Factor berdasarkan gejala yang Anda pilih.</p>
            </div>

            @if (!empty($redFlagWarnings))
                <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-lg text-sm flex items-start gap-3">
                    <div>
                        @foreach ($redFlagWarnings as $warning)
                            <div class="mb-2 last:mb-0">
                                <p class="font-semibold">{{ $warning['disease_name'] ?? $warning['disease_code'] ?: 'Peringatan' }}</p>
                                <p class="text-xs">{{ $warning['warning'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (empty($results))
                <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-8 text-center">
                    <svg class="w-12 h-12 text-brand-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-6 4h6M9 16v2m0-2v-2m-1-5v6m-1-4V6m0 0V4m0 0a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6v4m6-6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    <h3 class="text-brand-900 font-bold text-lg mb-2">Tidak Ada Kecocokan Memadai</h3>
                    <p class="text-neutral-600 mb-4">Berdasarkan gejala yang Anda pilih, sistem tidak dapat menghasilkan diagnosis dengan keyakinan yang cukup.</p>
                    <p class="text-neutral-600 text-sm">Saran: Coba pilih gejala yang lebih spesifik atau tingkatkan tingkat keyakinan pada gejala yang Anda alami.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($results as $result)
                        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6 mb-6">
                            <h3 class="text-brand-700 font-semibold text-base mb-3">{{ $result['disease_name'] }} ({{ $result['disease_code'] }})</h3>
                            <p class="text-neutral-600 text-sm mb-3">CF Akhir: <span class="font-bold text-brand-700">{{ number_format($result['final_cf'], 6) }}</span> | Tingkat Keyakinan Sistem: <span class="font-bold text-brand-700">{{ number_format($result['percentage'], 1) }}%</span></p>
                            @foreach ($result['evidences'] as $evidence)
                                <div class="text-sm text-neutral-600 mb-2">{{ $evidence['symptom_name'] }}: CF {{ $evidence['cf_evidence'] }}</div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    <h2 class="text-brand-900 font-bold text-lg mb-4">Rincian Perhitungan CF</h2>
                    @foreach ($results as $result)
                        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6 mb-6">
                            <h3 class="text-brand-700 font-semibold text-base mb-3">{{ $result['disease_name'] }} ({{ $result['disease_code'] }})</h3>
                            <p class="text-neutral-600 text-sm mb-3">CF Akhir: <span class="font-bold text-brand-700">{{ number_format($result['final_cf'], 6) }}</span> | Tingkat Keyakinan Sistem: <span class="font-bold text-brand-700">{{ number_format($result['percentage'], 1) }}%</span></p>
                        </div>
                    @endforeach
                </div>

                @if (!empty($logicTrace))
                    <div class="mt-8">
                        <h2 class="text-brand-900 font-bold text-lg mb-4">Trace Aturan Propositional</h2>
                        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
                            <table class="w-full text-sm border-collapse">
                                <thead>
                                    <tr class="bg-brand-50 border-b border-brand-200">
                                        <th class="px-3 py-2 text-left text-brand-700 font-medium">Kode Aturan</th>
                                        <th class="px-3 py-2 text-left text-brand-700 font-medium">Tipe</th>
                                        <th class="px-3 py-2 text-left text-brand-700 font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-100">
                                    @foreach ($logicTrace as $trace)
                                        <tr>
                                            <td class="px-3 py-2 font-mono text-xs">{{ $trace['rule_code'] }}</td>
                                            <td class="px-3 py-2 text-xs">{{ $trace['rule_type'] }}</td>
                                            <td class="px-3 py-2 text-xs">
                                                <span class="px-2 py-1 rounded text-xs {{ $trace['matched'] ? 'bg-green-100 text-green-700' : 'bg-neutral-100 text-neutral-600' }}">
                                                    {{ $trace['matched'] ? 'Cocok' : 'Tidak Cocok' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endif

            <div class="mt-12 pt-8 border-t border-brand-200">
                <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
                    <p class="text-neutral-600 text-sm"><strong>Disclaimer Medis:</strong> SIPANDA adalah prototipe akademik dan alat bantu informasi awal, bukan alat diagnosis klinis. Sistem tidak menggantikan dokter, tidak memberikan resep, dan tidak boleh mengklaim akurasi klinis tanpa evaluasi independen bersama tenaga medis. Selalu konsultasikan ke tenaga medis untuk diagnosis dan penanganan yang tepat. Hasil yang ditampilkan adalah "Tingkat Keyakinan Sistem", bukan probabilitas medis.</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <a href="/konsultasi" class="px-6 py-3 bg-brand-700 text-white font-medium rounded-xl hover:bg-brand-800 transition-colors">
                    Konsultasi Baru
                </a>
            </div>
        </div>
    @endif
</div>
