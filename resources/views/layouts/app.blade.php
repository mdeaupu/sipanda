<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans antialiased bg-base-200">

    {{-- NAVBAR mobile only --}}
    <x-nav sticky class="lg:hidden">
        <x-slot:brand>
            <x-app-brand />
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden me-3">
                <x-icon name="o-bars-3" class="cursor-pointer" />
            </label>
        </x-slot:actions>
    </x-nav>

    {{-- MAIN --}}
    @if (auth()->check())
    <x-main>
        {{-- SIDEBAR --}}
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit">

            {{-- BRAND --}}
            <x-app-brand class="px-5 pt-4" />

            {{-- MENU --}}
            <x-menu activate-by-route>

                {{-- User --}}
                @if ($user = auth()->user())
                    <x-menu-separator />

                    <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover
                        class="-mx-2 !-my-2 rounded">
                        <x-slot:actions>
                            <x-button icon="o-power" class="btn-circle btn-ghost btn-xs" tooltip-left="logoff"
                                no-wire-navigate link="/logout" />
                        </x-slot:actions>
                    </x-list-item>

                    <x-menu-separator />
                @endif

                <x-menu-item title="Hello" icon="o-sparkles" link="/" />

                {{-- Admin Menu --}}
                @if ($user && $user->role === 'admin')
                    <x-menu-sub title="Dashboard">
                        <x-menu-item title="Dashboard Admin" link="{{ route('admin.dashboard') }}" />
                    </x-menu-sub>

                    <x-menu-sub title="Riwayat Konsultasi">
                        <x-menu-item title="Daftar Konsultasi" link="{{ route('admin.consultations.index') }}" />
                    </x-menu-sub>

                    <x-menu-sub title="Data Penyakit">
                        <x-menu-item title="Kelola Penyakit" link="{{ route('admin.diseases.index') }}" />
                    </x-menu-sub>

                    <x-menu-sub title="Data Gejala">
                        <x-menu-item title="Kelola Gejala" link="{{ route('admin.symptoms.index') }}" />
                    </x-menu-sub>

                    <x-menu-sub title="Aturan / CF Rule">
                        <x-menu-item title="Kelola CF Rule" link="{{ route('admin.cf-rules.index') }}" />
                    </x-menu-sub>

                    <x-menu-separator />
                @endif

                <x-menu-sub title="Settings" icon="o-cog-6-tooth">
                    <x-menu-item title="Wifi" icon="o-wifi" link="####" />
                    <x-menu-item title="Archives" icon="o-archive-box" link="####" />
                </x-menu-sub>
            </x-menu>
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slots['slot'] ?? $slot }}
        </x-slot:content>
    </x-main>
    @else
    <main class="w-full mx-auto max-w-screen-2xl">
        {{ $slots['slot'] ?? $slot }}
    </main>
    @endif

    {{--  TOAST area --}}
    <x-toast />
</body>

</html>
