<nav class="bg-[#211047]/95 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-violet-500 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg tracking-tight leading-none">SIPANDA</h1>
                    <p class="text-white/70 text-xs leading-tight">Sistem Pakar Identifikasi Penyakit pada Mata</p>
                </div>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="px-4 py-1.5 bg-violet-600/80 text-white text-sm font-medium rounded-full hover:bg-violet-600 transition-colors">Beranda</a>
                <a href="{{ route('consultation.form') }}" class="text-white/90 text-sm font-medium hover:text-violet-200 transition-colors">Konsultasi</a>
                <a href="#cara-kerja" class="text-white/90 text-sm font-medium hover:text-violet-200 transition-colors">Edukasi</a>
                <a href="#daftar-penyakit" class="text-white/90 text-sm font-medium hover:text-violet-200 transition-colors">Tentang</a>
                <a href="{{ route('admin.login') }}" class="px-5 py-2 bg-violet-200 text-[#211047] rounded-xl font-semibold hover:bg-violet-300 transition-colors">Masuk</a>
            </div>
        </div>
    </div>
</nav>
