<div>
    @if (! $isValidToken)
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white rounded-xl border border-red-200 shadow-sm p-8 text-center">
                <svg class="w-12 h-12 text-red-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <h2 class="text-neutral-900 font-bold text-xl mb-2">Akses Tidak Diizinkan</h2>
                <p class="text-neutral-600 mb-6">{{ $errorMessage }}</p>
                <a href="/konsultasi" class="px-6 py-3 bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white font-medium rounded-xl hover:from-violet-700 hover:to-fuchsia-700 transition-all shadow-lg shadow-violet-500/25">
                    Kembali ke Form Konsultasi
                </a>
            </div>
        </div>
    @else
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <!-- Header Dark Violet + Stepper -->
            <header class="mb-8 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-[#180B36] via-[#2A1458] to-[#3B1D7A]"></div>
                <div class="relative z-10 p-6 lg:p-8 rounded-3xl text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium text-violet-200 mb-4">
                        Hasil Diagnosis
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-bold leading-tight mb-3">Hasil Identifikasi Penyakit Mata</h1>
                    <p class="text-white/80 text-sm lg:text-base max-w-xl">
                        Berikut adalah rincian perhitungan Certainty Factor (CF) berdasarkan gejala dan tingkat keyakinan yang Anda pilih.
                    </p>
                    <div class="mt-6 flex items-center gap-2 text-xs text-white/70 font-medium">
                        <div class="w-6 h-6 rounded-full bg-violet-400 flex items-center justify-center text-white text-[10px] font-bold">1</div>
                        <div class="h-px bg-white/30 flex-1"></div>
                        <div class="w-6 h-6 rounded-full bg-violet-400 flex items-center justify-center text-white text-[10px] font-bold">2</div>
                        <div class="h-px bg-white/30 flex-1"></div>
                        <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-white text-[10px] font-bold">3</div>
                        <span class="ml-1">Informasi Awal &middot; Pilih Gejala &middot; Hasil Diagnosis</span>
                    </div>
                </div>
            </header>

            <!-- Red-Flag Warning Banner (Merah mencolok, independen dari peringkat CF) -->
            @if (!empty($redFlagWarnings))
                <div class="bg-red-50 border border-red-500 text-red-900 rounded-2xl p-6 mb-8 flex items-start gap-4">
                    <div class="shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-red-900 font-bold text-sm mb-2">Peringatan Darurat Medis</h3>
                        <p class="text-red-800 text-sm leading-relaxed">
                            @foreach ($redFlagWarnings as $warning)
                                <span class="block mb-1">{{ $warning['warning'] }}</span>
                            @endforeach
                            <span class="block mt-2 text-xs text-red-600">Segera cari pertolongan dokter atau petugas kesehatan terdekat.</span>
                        </p>
                    </div>
                </div>
            @endif

            @if (empty($results))
                <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-3xl border border-neutral-200 shadow-sm p-10 text-center">
                            <svg class="w-16 h-16 text-neutral-400 mx-auto mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-6 4h6M9 16v2m0-2v-2m-1-5v6m-1-4V6m0 0V4m0 0a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6v4m6-6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <h3 class="text-neutral-900 font-bold text-lg mb-2">Tidak Ada Kecocokan Memadai</h3>
                            <p class="text-neutral-600 text-sm mb-4">
                                Berdasarkan gejala yang Anda pilih, sistem tidak dapat menghasilkan diagnosis dengan keyakinan yang cukup.
                            </p>
                            <p class="text-neutral-500 text-xs leading-relaxed">
                                Saran: Coba pilih gejala yang lebih spesifik atau tingkatkan tingkat keyakinan pada gejala yang Anda alami.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Grid Utama -->
                <div class="lg:grid lg:grid-cols-12 lg:gap-8">

                    <!-- Kiri (5 kolom): Kemungkinan Penyakit Utama -->
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-3xl border border-neutral-200 shadow-sm p-6 lg:p-8">
                            <div class="flex items-start gap-3 mb-4">
                                <div class="w-10 h-10 bg-violet-500 rounded-2xl flex items-center justify-center text-white text-xs font-bold">#1</div>
                                <div>
                                    <h3 class="text-neutral-900 font-bold text-lg mb-0">{{ $results[0]['disease_name'] }}</h3>
                                    <p class="text-neutral-500 text-xs font-mono">{{ $results[0]['disease_code'] }}</p>
                                </div>
                            </div>

                            <div class="mb-6">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $results[0]['result_status'] === 'positive' ? 'bg-green-100 text-green-700' : 'bg-neutral-100 text-neutral-600' }}">
                                    {{ $results[0]['result_status'] === 'positive' ? 'Kemungkinan Tinggi' : 'Perlu Perhatian' }}
                                </span>
                            </div>

                            <div class="space-y-3 mb-6">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-neutral-500 text-sm">Tingkat Keyakinan Sistem</span>
                                    <span class="text-4xl font-bold text-neutral-900">{{ number_format($results[0]['percentage'], 1) }}%</span>
                                    <span class="text-neutral-500 text-sm">({{ number_format($results[0]['final_cf'], 6) }})</span>
                                </div>
                                <div class="w-full bg-neutral-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-violet-600 to-fuchsia-600 h-2 rounded-full" style="width: {{ min($results[0]['percentage'] * 100, 100) }}%"></div>
                                </div>
                            </div>

                            <p class="text-neutral-600 text-sm leading-relaxed mb-6">
                                Berdasarkan gejala yang Anda pilih dan tingkat keyakinan yang ditetapkan, sistem mengidentifikasi <strong>{{ $results[0]['disease_name'] }}</strong> sebagai kemungkinan utama dengan tingkat keyakinan sistem sebesar <strong>{{ number_format($results[0]['percentage'], 1) }}%</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- Kanan (7 kolom): Detail Perhitungan CF -->
                    <div class="lg:col-span-7">
                        <div class="bg-white rounded-3xl border border-neutral-200 shadow-sm p-6 lg:p-8">
                            <h3 class="text-neutral-900 font-bold text-lg mb-6">Detail Perhitungan Certainty Factor (CF)</h3>

                            <!-- Evidence Tabel -->
                            <table class="w-full text-sm mb-8">
                                <thead>
                                    <tr class="text-left border-b border-neutral-200">
                                        <th class="px-3 py-3 text-neutral-500 text-xs font-medium uppercase">Kode</th>
                                        <th class="px-3 py-3 text-neutral-500 text-xs font-medium uppercase">Gejala</th>
                                        <th class="px-3 py-3 text-neutral-500 text-xs font-medium uppercase text-right">CF User</th>
                                        <th class="px-3 py-3 text-neutral-500 text-xs font-medium uppercase text-right">CF Rule</th>
                                        <th class="px-3 py-3 text-neutral-500 text-xs font-medium uppercase text-right">CF Evidence</th>
                                        <th class="px-3 py-3 text-neutral-500 text-xs font-medium uppercase">Tipe</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-100">
                                    @foreach ($results[0]['evidences'] as $evidence)
                                        <tr class="group hover:bg-neutral-50">
                                            <td class="px-3 py-3 text-neutral-900 font-mono text-xs">{{ $evidence['symptom_code'] }}</td>
                                            <td class="px-3 py-3 text-neutral-700 text-sm">{{ $evidence['symptom_name'] }}</td>
                                            <td class="px-3 py-3 text-neutral-700 text-sm text-right">{{ number_format($evidence['cf_user'], 2) }}</td>
                                            <td class="px-3 py-3 text-neutral-700 text-sm text-right">{{ number_format($evidence['cf_rule'], 2) }}</td>
                                            <td class="px-3 py-3 font-mono text-xs {{ $evidence['evidence_type'] === 'supporting' ? 'text-green-700' : 'text-red-700' }}">{{ number_format($evidence['cf_evidence'], 6) }}</td>
                                            <td class="px-3 py-3">
                                                <span class="px-2 py-1 rounded text-xs {{ $evidence['evidence_type'] === 'supporting' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                    {{ $evidence['evidence_type'] === 'supporting' ? 'Supporting' : 'Opposing' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Langkah Penggabungan CF -->
                            <h4 class="text-neutral-900 font-bold text-sm mb-3">Langkah Penggabungan CF</h4>
                            <div class="space-y-2 mb-8">
                                @foreach ($results[0]['evidences'] as $evidence)
                                    <div class="flex items-center justify-between px-3 py-2 bg-neutral-50 rounded-lg text-sm">
                                        <span class="text-neutral-600 font-mono">{{ $evidence['symptom_code'] }} (position {{ $evidence['combine_position'] }})</span>
                                        @if ($evidence['combined_cf_after'] !== null)
                                            <span class="font-mono text-neutral-900">{{ number_format($evidence['combined_cf_after'], 6) }}</span>
                                        @else
                                            <span class="text-neutral-500">-</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grid Bawah -->
                <div class="lg:grid lg:grid-cols-12 lg:gap-8 mt-8">

                    <!-- Kiri (5 kolom): Kemungkinan Penyakit Lainnya -->
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-3xl border border-neutral-200 shadow-sm p-6 lg:p-8">
                            <h3 class="text-neutral-900 font-bold text-lg mb-6">Kemungkinan Penyakit Lainnya</h3>

                            @if (count($results) > 1)
                                <div class="space-y-4">
                                    @for ($i = 1; $i < count($results); $i++)
                                        @php
                                            $r = $results[$i];
                                        @endphp
                                        <div class="flex items-start gap-3 p-3 rounded-xl border border-neutral-100 hover:bg-neutral-50 transition-colors">
                                            <div class="w-6 h-6 rounded-full bg-neutral-200 flex items-center justify-center text-neutral-500 text-[10px] font-bold shrink-0">{{ $i + 1 }}</div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex justify-between items-baseline mb-1">
                                                    <h4 class="text-neutral-900 font-semibold text-sm">{{ $r['disease_name'] }}</h4>
                                                    <span class="text-violet-600 font-mono text-xs">{{ $r['disease_code'] }}</span>
                                                </div>
                                                <p class="text-neutral-500 text-xs mb-2">Tingkat Keyakinan Sistem: <span class="font-bold text-neutral-700">{{ number_format($r['percentage'], 1) }}%</span></p>
                                                <div class="w-full bg-neutral-200 rounded-full h-1.5">
                                                    <div class="bg-violet-500 h-1.5 rounded-full" style="width: {{ min($r['percentage'] * 100, 100) }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            @else
                                <p class="text-neutral-500 text-sm text-center py-4">
                                    Tidak ada kemungkinan penyakit lain yang terdeteksi.
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Kanan (7 kolom): Informasi Penyakit + Logic Trace + Disclaimer -->
                    <div class="lg:col-span-7">
                        <div class="space-y-6">
                            <!-- Informasi Penyakit -->
                            <div class="bg-[#F5F3FF] rounded-2xl p-6">
                                <h4 class="text-violet-900 font-bold text-sm mb-3">Informasi Penyakit</h4>
                                <p class="text-neutral-600 text-sm leading-relaxed">
                                    <strong>{{ $results[0]['disease_name'] }}</strong> ({{ $results[0]['disease_code'] }}) adalah salah satu penyakit mata yang tercatat dalam basis pengetahuan SIPANDA. Hasil di atas merupakan indikasi awal berdasarkan perhitungan Certainty Factor dari gejala yang Anda pilih.
                                </p>
                            </div>

                            <!-- Logic Trace -->
                            @if (!empty($logicTrace))
                                <div class="bg-white rounded-2xl border border-neutral-200 shadow-sm p-6">
                                    <h4 class="text-neutral-900 font-bold text-sm mb-4">Trace Aturan Propositional</h4>
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="text-left border-b border-neutral-200">
                                                <th class="px-3 py-2 text-neutral-500 text-xs font-medium uppercase">Kode Aturan</th>
                                                <th class="px-3 py-2 text-neutral-500 text-xs font-medium uppercase">Tipe</th>
                                                <th class="px-3 py-2 text-neutral-500 text-xs font-medium uppercase">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-neutral-100">
                                            @foreach ($logicTrace as $trace)
                                                <tr>
                                                    <td class="px-3 py-2 font-mono text-xs text-neutral-700">{{ $trace['rule_code'] }}</td>
                                                    <td class="px-3 py-2 text-xs text-neutral-700">{{ $trace['rule_type'] }}</td>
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
                            @endif

                            <!-- Disclaimer Medis -->
                            <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6">
                                <h4 class="text-amber-900 font-bold text-sm mb-3">Disclaimer Medis</h4>
                                <p class="text-amber-800 text-sm leading-relaxed">
                                    SIPANDA adalah prototipe akademik dan alat bantu informasi awal, bukan alat diagnosis klinis. Sistem tidak menggantikan dokter, tidak memberikan resep, dan tidak boleh mengklaim akurasi klinis tanpa evaluasi independen bersama tenaga medis. Selalu konsultasikan ke tenaga medis untuk diagnosis dan penanganan yang tepat. Hasil yang ditampilkan adalah "Tingkat Keyakinan Sistem", bukan probabilitas medis.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bar Tombol Aksi -->
                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-between items-center border-t border-neutral-100 pt-8">
                    <a href="/konsultasi" class="px-6 py-3 bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white text-sm font-medium rounded-xl hover:from-violet-700 hover:to-fuchsia-700 transition-all shadow-lg shadow-violet-500/25 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Konsultasi Ulang
                    </a>
                    <button onclick="window.print()" class="px-6 py-3 bg-white border border-neutral-200 text-neutral-700 text-sm font-medium rounded-xl hover:bg-neutral-50 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm6-10V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6z" />
                        </svg>
                        Cetak Hasil
                    </button>
                    <a href="/" class="px-6 py-3 bg-white border border-neutral-200 text-neutral-700 text-sm font-medium rounded-xl hover:bg-neutral-50 transition-all">
                        Kembali ke Beranda
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
