<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPANDA - Sistem Pakar Identifikasi Penyakit Mata</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-brand-50 text-neutral-800 font-sans antialiased">

    <x-sipanda.public-navbar />

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-700 text-white mb-6 mx-auto">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-brand-900 mb-4">SIPANDA</h1>
            <p class="text-lg text-neutral-600 mb-6">
                Sistem Pakar Identifikasi Penyakit pada Mata menggunakan metode Certainty Factor.
                Dapatkan indikasi awal mengenai kemungkinan penyakit mata berdasarkan gejala yang Anda alami.
            </p>

            <x-sipanda.medical-disclaimer>
                <strong>Penting:</strong> SIPANDA adalah prototipe akademik dan alat bantu informasi awal, bukan alat diagnosis klinis.
                Sistem tidak menggantikan dokter, tidak memberikan resep, dan tidak boleh mengklaim akurasi klinis tanpa evaluasi independen bersama tenaga medis.
                Selalu konsultasikan ke tenaga medis untuk diagnosis dan penanganan yang tepat.
            </x-sipanda.medical-disclaimer>

            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('consultation.form') }}"
                   class="px-8 py-4 bg-brand-700 text-white text-lg font-medium rounded-xl hover:bg-brand-800 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                    Mulai Konsultasi
                </a>
                <a href="#" class="px-8 py-4 bg-white text-brand-700 border border-brand-300 text-lg font-medium rounded-xl hover:bg-brand-50 transition-colors">
                    Baca Panduan Pengguna
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl border border-brand-200 p-6 shadow-sm">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-brand-900 font-semibold text-lg mb-2">Pilih Gejala</h3>
                <p class="text-neutral-600 text-sm">Pilih gejala yang Anda alami dari daftar yang tersedia.</p>
            </div>

            <div class="bg-white rounded-xl border border-brand-200 p-6 shadow-sm">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <h3 class="text-brand-900 font-semibold text-lg mb-2">Masukkan Keyakinan</h3>
                <p class="text-neutral-600 text-sm">Tentukan tingkat keyakinan Anda pada setiap gejala yang dipilih.</p>
            </div>

            <div class="bg-white rounded-xl border border-brand-200 p-6 shadow-sm">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-6 4h6m-6 4h6M9 16v2m0-2v-2m-1-5v6m-1-4V6m0 0V4m0 0a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6v4m6-6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <h3 class="text-brand-900 font-semibold text-lg mb-2">Lihat Hasil</h3>
                <p class="text-neutral-600 text-sm">Dapatkan ranking kemungkinan penyakit dan rincian perhitungan CF.</p>
            </div>
        </div>

        <div class="mt-16 pt-8 border-t border-brand-200">
            <h2 class="text-brand-900 font-bold text-xl mb-6 text-center">Penyakit yang Terdeteksi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach (['P01' => 'Selulitis Orbitalis', 'P02' => 'Glaukoma', 'P03' => 'Katarak', 'P04' => 'Konjungtivitis', 'P05' => 'Uveitis', 'P06' => 'Degenerasi Makula', 'P07' => 'Ablasio Retina', 'P08' => 'Pterygium', 'P09' => 'Miopia', 'P10' => 'Oftalmia Neonatorum'] as $code => $name)
                    <div class="bg-white rounded-lg border border-brand-100 p-4 text-center hover:border-brand-300 transition-colors">
                        <span class="text-brand-700 font-mono text-sm">{{ $code }}</span>
                        <p class="text-neutral-600 text-sm mt-1">{{ $name }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

</body>
</html>
