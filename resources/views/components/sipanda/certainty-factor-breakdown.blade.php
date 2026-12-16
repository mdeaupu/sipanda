<x-slot>
    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
        <h3 class="text-brand-900 font-semibold text-lg mb-4">Rincian Perhitungan CF</h3>
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-brand-50 border-b border-brand-200">
                    <th class="px-3 py-2 text-left text-brand-700 font-medium">#</th>
                    <th class="px-3 py-2 text-left text-brand-700 font-medium">Gejala</th>
                    <th class="px-3 py-2 text-right text-brand-700 font-medium">CF User</th>
                    <th class="px-3 py-2 text-right text-brand-700 font-medium">CF Rule</th>
                    <th class="px-3 py-2 text-right text-brand-700 font-medium">CF Evidence</th>
                    <th class="px-3 py-2 text-right text-brand-700 font-medium">Combined After</th>
                    <th class="px-3 py-2 text-left text-brand-700 font-medium">Tipe</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-100">
                @foreach ($evidences as $index => $e)
                    <tr class="{{ $index % 2 === 0 ? 'bg-brand-50' : 'bg-white' }}">
                        <td class="px-3 py-2">{{ $e['combine_position'] }}</td>
                        <td class="px-3 py-2">{{ $e['symptom_name'] }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($e['cf_user'], 3) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($e['cf_rule'], 3) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($e['cf_evidence'], 3) }}</td>
                        <td class="px-3 py-2 text-right">{{ $e['combined_cf_after'] !== null ? number_format($e['combined_cf_after'], 3) : '-' }}</td>
                        <td class="px-3 py-2">
                            <span class="text-xs px-2 py-1 rounded {{ $e['evidence_type'] === 'supporting' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $e['evidence_type'] === 'supporting' ? 'Pendukung' : 'Penolak' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-slot>
