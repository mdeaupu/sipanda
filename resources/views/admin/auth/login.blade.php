<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - SIPANDA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased bg-brand-50">

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl border border-brand-200 shadow-lg p-8">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-brand-700 text-white mb-4 mx-auto">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h1 class="text-brand-900 font-bold text-2xl">Masuk Admin</h1>
                    <p class="text-neutral-600 text-sm mt-2">SIPANDA — Sistem Pakar Identifikasi Penyakit Mata</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-900 px-4 py-3 rounded-lg mb-6">
                        <ul class="text-sm list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                            required autofocus>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Kata Sandi</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                            required>
                    </div>

                    <button type="submit"
                        class="w-full px-4 py-3 bg-brand-700 text-white font-medium rounded-lg hover:bg-brand-800 transition-colors">
                        Masuk
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-neutral-600">
                    <p>Hubungi administrator untuk mendapatkan kredensial masuk.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
