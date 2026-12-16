<x-slot>
    <nav class="bg-brand-950 border-b border-brand-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <x-sipanda.app-logo />
                </div>
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('consultation.form') }}" class="text-brand-100 hover:text-brand-300 text-sm font-medium transition-colors">
                        Mulai Konsultasi
                    </a>
                    <span class="text-xs text-brand-300">Confidence</span>
                </div>
            </div>
        </div>
    </nav>
</x-slot>
