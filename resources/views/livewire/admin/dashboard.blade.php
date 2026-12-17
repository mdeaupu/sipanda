<div>
    <div class="mb-8">
        <h1 class="text-brand-900 font-bold text-2xl">Dashboard Administrator</h1>
        <p class="text-neutral-600">Ringkasan knowledge base dan aktivitas konsultasi.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-600 text-sm font-medium">Penyakit Aktif</p>
                    <p class="text-brand-900 font-bold text-2xl">{{ $totalDiseases }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-6 4h6m-6 4h6M9 16v2m0-2v-2m-1-5v6m-1-4V6m0 0V4m0 0a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6v4m6-6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-600 text-sm font-medium">Gejala Aktif</p>
                    <p class="text-brand-900 font-bold text-2xl">{{ $totalSymptoms }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-600 text-sm font-medium">Aturan CF</p>
                    <p class="text-brand-900 font-bold text-2xl">{{ $totalCfRules }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-600 text-sm font-medium">Konsultasi Selesai</p>
                    <p class="text-brand-900 font-bold text-2xl">{{ $totalConsultations }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-brand-200 shadow-sm p-6">
        <h2 class="text-brand-900 font-bold text-lg mb-4">Menu Tersedia</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('admin.diseases.index') }}"
                class="p-4 border border-brand-200 rounded-lg hover:bg-brand-50 transition-colors flex items-center gap-3">
                <span class="text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </span>
                <span class="font-medium text-neutral-700">Kelola Penyakit</span>
            </a>
            <a href="{{ route('admin.symptoms.index') }}"
                class="p-4 border border-brand-200 rounded-lg hover:bg-brand-50 transition-colors flex items-center gap-3">
                <span class="text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </span>
                <span class="font-medium text-neutral-700">Kelola Gejala</span>
            </a>
            <a href="{{ route('admin.cf-rules.index') }}"
                class="p-4 border border-brand-200 rounded-lg hover:bg-brand-50 transition-colors flex items-center gap-3">
                <span class="text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </span>
                <span class="font-medium text-neutral-700">Aturan CF Rule</span>
            </a>
            <a href="{{ route('admin.consultations.index') }}"
                class="p-4 border border-brand-200 rounded-lg hover:bg-brand-50 transition-colors flex items-center gap-3">
                <span class="text-brand-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
                <span class="font-medium text-neutral-700">Riwayat Konsultasi</span>
            </a>
        </div>
    </div>
</div>
