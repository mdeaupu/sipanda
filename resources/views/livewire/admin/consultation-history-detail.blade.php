<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-brand-900 font-bold text-2xl">Detail Konsultasi</h1>
            <p class="text-neutral-600">Hasil diagnosis dan snapshot aturan pada waktu konsultasi.</p>
        </div>

        <a href="{{ route('admin.consultations.index') }}"
            class="px-4 py-2 border border-neutral-300 text-neutral-700 rounded-lg hover:bg-neutral-50 text-sm font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6 mb-6">
        <h2 class="text-brand-900 font-bold text-lg mb-3">Informasi Konsultasi</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="col-span-2">
                <dt class="text-xs font-medium text-neutral-500 uppercase">Public ID</dt>
                <dd class="text-neutral-700 font-mono text-sm">{{ $consultation->public_id }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-neutral-500 uppercase">Nama Tampilan</dt>
                <dd class="text-neutral-700 text-sm">{{ $consultation->display_name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-neutral-500 uppercase">Usia</dt>
                <dd class="text-neutral-700 text-sm">{{ $consultation->age ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-neutral-500 uppercase">Status</dt>
                <dd class="text-neutral-700 text-sm">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                        Selesai
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-neutral-500 uppercase">Waktu Konsultasi</dt>
                <dd class="text-neutral-700 text-sm">{{ $consultation->consulted_at ? $consultation->consulted_at->format('d M Y H:i') : '-' }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-xs font-medium text-neutral-500 uppercase">Snapshot Knowledge Base</dt>
                <dd class="text-neutral-600 text-sm text-break">
                    @if (!empty($kbSnapshot))
                        <ul class="list-disc list-inside text-xs mt-1">
                            <li>Penyakit: {{ $kbSnapshot['disease_count'] ?? '-' }}</li>
                            <li>Gejala: {{ $kbSnapshot['symptom_count'] ?? '-' }}</li>
                            <li>Aturan CF: {{ $kbSnapshot['rule_count'] ?? '-' }}</li>
                            <li>Aturan Logika: {{ $kbSnapshot['logic_rule_count'] ?? '-' }}</li>
                            <li>Dihasilkan: {{ $kbSnapshot['generated_at'] ?? '-' }}</li>
                        </ul>
                    @else
                        <span class="text-neutral-400 text-sm">Tidak tersedia</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    {{-- Gejala yang dipilih --}}
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6 mb-6">
        <h2 class="text-brand-900 font-bold text-lg mb-3">Gejala yang Dipilih</h2>
        @if (empty($symptoms))
            <p class="text-neutral-500 text-sm">Tidak ada gejala yang dicatat.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($symptoms as $symptom)
                    <div class="bg-brand-50 border border-brand-200 rounded-lg p-3">
                        <p class="text-xs font-mono text-brand-700 mb-1">{{ $symptom['symptom_code'] }}</p>
                        <p class="text-xs text-neutral-700">{{ $symptom['symptom_name'] }}</p>
                        <p class="text-xs font-bold text-brand-700">CF User: {{ number_format($symptom['user_cf'], 3) }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Hasil Diagnosis --}}
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6 mb-6">
        <h2 class="text-brand-900 font-bold text-lg mb-3">Hasil Diagnosis</h2>
        @if (empty($results))
            <p class="text-neutral-500 text-sm">Tidak ada hasil diagnosis yang dicatat.</p>
        @else
            <div class="space-y-3">
                @foreach ($results as $result)
                    <div class="p-4 border border-brand-200 rounded-lg">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-brand-700 font-semibold">{{ $result['disease_name'] }} ({{ $result['disease_code'] }})</h3>
                            <span class="text-xs font-bold
                                {{ $result['result_status'] === 'matched' ? 'text-green-700 bg-green-50' : 'text-neutral-600 bg-neutral-50' }}
                                px-2 py-1 rounded">
                                {{ $result['result_status'] }}
                            </span>
                        </div>
                        <p class="text-neutral-600 text-sm mb-2">
                            CF Akhir: <span class="font-bold text-brand-700">{{ number_format($result['final_cf'], 6) }}</span>
                            | Peringkat: <span class="font-bold">{{ $result['ranking'] }}</span>
                        </p>
                        <div class="text-xs text-neutral-500 space-y-1">
                            @foreach ($result['evidences'] as $evidence)
                                <div class="flex justify-between">
                                    <span>{{ $evidence['symptom_code'] }} - {{ $evidence['symptom_name'] }}</span>
                                    <span class="font-mono">{{ $evidence['evidence_type'] }}: {{ number_format($evidence['cf_evidence'], 6) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Trace Aturan Propositional --}}
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
        <h2 class="text-brand-900 font-bold text-lg mb-3">Trace Aturan Propositional</h2>
        @if (empty($logicTrace))
            <p class="text-neutral-500 text-sm">Tidak ada trace aturan yang dicatat.</p>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-brand-50 border-b border-brand-200">
                    <tr>
                        <th class="px-4 py-3 font-medium text-neutral-700">Kode Aturan</th>
                        <th class="px-4 py-3 font-medium text-neutral-700">Tipe</th>
                        <th class="px-4 py-3 font-medium text-neutral-700 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-100">
                    @foreach ($logicTrace as $trace)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-brand-700">{{ $trace['rule_code'] }}</td>
                            <td class="px-4 py-3 text-xs text-neutral-700">{{ $trace['rule_type'] }}</td>
                            <td class="px-4 py-3 text-xs text-right">
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $trace['matched'] ? 'bg-green-100 text-green-700' : 'bg-neutral-100 text-neutral-600' }}">
                                    {{ $trace['matched'] ? 'Cocok' : 'Tidak Cocok' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
