<!DOCTYPE html>
<html lang="id" data-page-kind="software">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="page-type" content="landing">
    <meta name="site-kind" content="software">
    <title>SIPANDA - Sistem Pakar Identifikasi Penyakit Mata</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0F0A1F] text-white font-sans antialiased">

    <x-sipanda.public-navbar />

    <main>
        <!-- Hero Section -->
        <section class="relative bg-gradient-to-br from-[#180B36] via-[#2A1458] to-[#3B1D7A] text-white py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
            <svg class="w-full h-16 text-white absolute bottom-0 left-0" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path d="M0,60 Q720,120 1440,60 L1440,120 L0,120 Z" />
            </svg>

            <div class="max-w-7xl mx-auto relative z-10">
                <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-xs font-medium text-violet-200 mb-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                            Sistem Pakar Kesehatan Mata
                        </div>
                        <h1 class="text-4xl lg:text-5xl font-bold leading-tight mb-6">
                            Identifikasi Penyakit Mata Secara
                            <br>
                            <span class="text-violet-300">Cepat, Akurat,</span>
                            dan Terstruktur
                        </h1>
                        <p class="text-white/70 text-lg leading-relaxed mb-8 max-w-xl">
                            SIPANDA menggunakan metode Certainty Factor (CF) untuk membantu Anda mengenali kemungkinan penyakit mata berdasarkan gejala yang dialami. Sistem pakar ini mengolah bukti gejala dengan nilai keyakinan untuk menghasilkan indikasi awal yang terstruktur dan dapat dipertanggungjawabkan.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('consultation.form') }}" class="px-8 py-4 bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white text-lg font-semibold rounded-2xl shadow-lg shadow-violet-500/30 hover:from-violet-600 hover:to-fuchsia-600 transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                                Mulai Konsultasi &rarr;
                            </a>
                            <a href="#cara-kerja" class="px-8 py-4 border border-white/40 text-white text-lg font-semibold rounded-2xl hover:bg-white/10 transition-all">
                                Pelajari Sistem
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 flex flex-col items-center justify-center">
                        <div class="relative w-full max-w-md mb-8">
                            <svg class="w-full h-auto" viewBox="0 0 400 400" fill="none">
                                <defs>
                                    <radialGradient id="irisGradient" cx="50%" cy="50%" r="50%" fx="50%" fy="50%">
                                        <stop offset="0%" stop-color="#8B5CF6" />
                                        <stop offset="100%" stop-color="#4C1D95" />
                                    </radialGradient>
                                </defs>
                                <circle cx="200" cy="200" r="160" fill="#2A1458" stroke="#8B5CF6/30" stroke-width="2" />
                                <circle cx="200" cy="200" r="100" fill="url(#irisGradient)" opacity="0.6" />
                                <circle cx="200" cy="200" r="40" fill="#180B36" />
                                <circle cx="200" cy="200" r="20" fill="#111827" />
                                <path d="M200,40 L200,360 M40,200 L360,200" stroke="#8B5CF6/20" stroke-width="1" />
                                <path d="M80,80 Q200,200 320,80 M80,320 Q200,200 320,320" stroke="#8B5CF6/20" stroke-width="1" fill="none" />
                            </svg>
                        </div>

                        <div class="w-full max-w-md bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 shadow-2xl">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-violet-500/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-violet-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-white">Certainty Factor (CF)</h3>
                            </div>
                            <div class="flex items-center justify-center mb-4">
                                <div class="relative w-24 h-24">
                                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                        <circle cx="50" cy="50" r="40" stroke="#374151" stroke-width="8" fill="none" />
                                        <circle cx="50" cy="50" r="40" stroke="url(#cfGradient)" stroke-width="8" fill="none" stroke-dasharray="251" stroke-dashoffset="50" />
                                        <defs>
                                            <linearGradient id="cfGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#8B5CF6" />
                                                <stop offset="100%" stop-color="#D946EF" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <span class="text-2xl font-bold text-white">CF</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-white/60 text-sm text-center">Metode Berbasis Pengetahuan Pakar</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4 Keunggulan -->
        <section class="bg-[#0F0A1F] py-12 px-4 sm:px-6 lg:px-8 border-y border-white/5">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 divide-y divide-white/10 md:divide-y-0 lg:divide-y-0 lg:divide-x divide-white/10">
                    <div class="p-4 flex flex-col items-center text-center lg:text-left">
                        <div class="w-10 h-10 bg-violet-500/20 rounded-lg flex items-center justify-center mb-3 text-violet-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h4 class="text-white font-semibold mb-1">Cepat</h4>
                        <p class="text-white/50 text-sm">Proses identifikasi dalam hitungan menit</p>
                    </div>
                    <div class="p-4 flex flex-col items-center text-center lg:text-left">
                        <div class="w-10 h-10 bg-violet-500/20 rounded-lg flex items-center justify-center mb-3 text-violet-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                        </div>
                        <h4 class="text-white font-semibold mb-1">Akurat</h4>
                        <p class="text-white/50 text-sm">Menggunakan metode Certainty Factor (CF)</p>
                    </div>
                    <div class="p-4 flex flex-col items-center text-center lg:text-left">
                        <div class="w-10 h-10 bg-violet-500/20 rounded-lg flex items-center justify-center mb-3 text-violet-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-6 4h6m-6 4h6M9 16v2m0-2v-2m-1-5v6m-1-4V6m0 0V4m0 0a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6v4m6-6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                        </div>
                        <h4 class="text-white font-semibold mb-1">Terstruktur</h4>
                        <p class="text-white/50 text-sm">Berdasarkan basis pengetahuan pakar</p>
                    </div>
                    <div class="p-4 flex flex-col items-center text-center lg:text-left">
                        <div class="w-10 h-10 bg-violet-500/20 rounded-lg flex items-center justify-center mb-3 text-violet-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-white font-semibold mb-1">Informatif</h4>
                        <p class="text-white/50 text-sm">Dilengkapi deskripsi, penanganan, dan peringatan</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistik Banner -->
        <section class="bg-[#180B36] py-12 px-4 sm:px-6 lg:px-8 border-t border-white/5">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 md:p-12">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                        @php
                            try {
                                $diseaseCount = \App\Models\Disease::count();
                                $symptomCount = \App\Models\Symptom::count();
                                $ruleCount = \App\Models\LogicRule::where('rule_type', 'diagnosis')->count();
                            } catch (\Exception $e) {
                                $diseaseCount = 10;
                                $symptomCount = 41;
                                $ruleCount = 31;
                            }
                        @endphp
                        <div>
                            <div class="text-3xl font-bold text-violet-300 mb-1">{{ $diseaseCount }}</div>
                            <div class="text-white/60 text-sm">Jenis Penyakit</div>
                        </div>
                        <div class="border-l border-white/10 py-4">
                            <div class="text-3xl font-bold text-violet-300 mb-1">{{ $symptomCount }}</div>
                            <div class="text-white/60 text-sm">Gejala</div>
                        </div>
                        <div class="border-l border-white/10 py-4">
                            <div class="text-3xl font-bold text-violet-300 mb-1">{{ $ruleCount }}</div>
                            <div class="text-white/60 text-sm">Aturan (Rule)</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Kerja Section -->
        <section id="cara-kerja" class="bg-white text-neutral-900 py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-neutral-900 mb-4">Cara Kerja Sistem</h2>
                    <p class="text-neutral-500 max-w-2xl mx-auto">Tiga langkah sederhana untuk mendapatkan indikasi awal penyakit mata Anda.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-[#F5F3FF] rounded-2xl p-8 text-center">
                        <div class="w-14 h-14 bg-violet-100 rounded-xl flex items-center justify-center mx-auto mb-6 text-violet-700">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Pilih Gejala</h3>
                        <p class="text-neutral-600">Pilih gejala yang Anda alami dari daftar yang tersedia.</p>
                    </div>
                    <div class="bg-[#F5F3FF] rounded-2xl p-8 text-center">
                        <div class="w-14 h-14 bg-violet-100 rounded-xl flex items-center justify-center mx-auto mb-6 text-violet-700">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Masukkan Keyakinan</h3>
                        <p class="text-neutral-600">Tentukan tingkat keyakinan Anda pada setiap gejala yang dipilih.</p>
                    </div>
                    <div class="bg-[#F5F3FF] rounded-2xl p-8 text-center">
                        <div class="w-14 h-14 bg-violet-100 rounded-xl flex items-center justify-center mx-auto mb-6 text-violet-700">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m-6 4h6m-6 4h6M9 16v2m0-2v-2m-1-5v6m-1-4V6m0 0V4m0 0a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6v4m6-6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Lihat Hasil</h3>
                        <p class="text-neutral-600">Dapatkan ranking kemungkinan penyakit dan rincian perhitungan CF.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Daftar Penyakit Section -->
        <section id="daftar-penyakit" class="bg-[#0F0A1F] text-white py-20 px-4 sm:px-6 lg:px-8 border-t border-white/5">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold mb-4">Penyakit yang Terdeteksi</h2>
                    <p class="text-white/60 max-w-2xl mx-auto">SIPANDA mengenal 10 jenis penyakit mata berdasarkan basis pengetahuan pakar yang diverifikasi.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach (['P01' => 'Selulitis Orbitalis', 'P02' => 'Glaukoma', 'P03' => 'Katarak', 'P04' => 'Konjungtivitis', 'P05' => 'Uveitis', 'P06' => 'Degenerasi Makula', 'P07' => 'Ablasio Retina', 'P08' => 'Pterygium', 'P09' => 'Miopia', 'P10' => 'Oftalmia Neonatorum'] as $code => $name)
                        <div class="bg-white/5 border border-white/10 rounded-xl p-4 text-center hover:bg-white/10 transition-colors">
                            <span class="text-violet-300 font-mono text-sm block mb-1">{{ $code }}</span>
                            <p class="text-white text-sm">{{ $name }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Medical Disclaimer -->
        <section class="bg-[#180B36] py-12 px-4 sm:px-6 lg:px-8 border-t border-white/5">
            <div class="max-w-7xl mx-auto">
                <x-sipanda.medical-disclaimer>
                    <strong>Penting:</strong> SIPANDA adalah prototipe akademik dan alat bantu informasi awal, bukan alat diagnosis klinis. Sistem tidak menggantikan dokter, tidak memberikan resep, dan tidak boleh mengklaim akurasi klinis tanpa evaluasi independen bersama tenaga medis. Selalu konsultasikan ke tenaga medis untuk diagnosis dan penanganan yang tepat.
                </x-sipanda.medical-disclaimer>
            </div>
        </section>
    </main>

</body>
</html>
