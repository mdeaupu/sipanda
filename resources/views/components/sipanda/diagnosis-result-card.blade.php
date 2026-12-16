<x-slot>
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-brand-900 font-semibold text-lg">{{ $disease['disease_name'] }}</h3>
                <p class="text-brand-600 text-sm">{{ $disease['disease_code'] }} @if($isRedFlag ?? false)<span class="bg-amber-100 text-amber-800 text-xs px-2 py-0.5 rounded ml-2">Kondisi Serius</span>@endif</p>
            </div>
            <div class="text-right">
                <span class="text-2xl font-bold text-brand-700">{{ number_format($disease['percentage'], 1) }}%</span>
                <p class="text-xs text-brand-600">Tingkat Keyakinan Sistem</p>
            </div>
        </div>

        @if (!empty($disease['evidences']))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <h5 class="text-green-700 font-semibold text-sm mb-2">Evidence Pendukung</h5>
                    <ul class="space-y-2">
                        @foreach ($disease['evidences'] as $e)
                            @if ($e['evidence_type'] === 'supporting')
                                <li class="flex justify-between items-center p-2 bg-green-50 rounded border border-green-100">
                                    <span class="text-sm">{{ $e['symptom_name'] }}</span>
                                    <span class="text-xs text-green-600">CF: {{ number_format($e['cf_evidence'], 3) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h5 class="text-red-700 font-semibold text-sm mb-2">Evidence Penolak</h5>
                    <ul class="space-y-2">
                        @foreach ($disease['evidences'] as $e)
                            @if ($e['evidence_type'] === 'opposing')
                                <li class="flex justify-between items-center p-2 bg-red-50 rounded border border-red-100">
                                    <span class="text-sm">{{ $e['symptom_name'] }}</span>
                                    <span class="text-xs text-red-600">CF: {{ number_format($e['cf_evidence'], 3) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <p class="text-neutral-600 text-sm">{{ $disease['disease_name'] }} adalah hipotesis berdasarkan gejala yang Anda pilih dan tingkat keyakinan sistem. Konsultasikan ke tenaga medis untuk diagnosis pasti.</p>
    </div>
</x-slot>
