<!DOCTYPE html>
<html lang="id" x-data="{
    dark: localStorage.getItem('lombokhype-theme') === 'dark',
    toggleDark() {
        this.dark = !this.dark;
        localStorage.setItem('lombokhype-theme', this.dark ? 'dark' : 'light');
    }
}" :class="{ 'dark': dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' — '.$siteSettings['platform_name'] : $siteSettings['platform_name'].' — Event Komunitas Gratis di Lombok' }}</title>
    <meta name="description" content="{{ $description ?? 'Temukan, daftar, dan publikasikan event komunitas, esports, kampus, dan olahraga di Lombok secara gratis.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur dark:border-slate-800 dark:bg-slate-900/95">
        <div class="mx-auto max-w-5xl px-4">
            <div class="flex items-center justify-between gap-3 py-2.5">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-xl py-1 pr-2">
                    <span class="inline-flex items-center rounded-xl bg-white p-1 shadow-sm ring-1 ring-slate-200/80">
                        <img src="{{ asset('images/lombokhype-logo.png') }}" alt="Logo {{ $siteSettings['platform_name'] }}" class="h-9 w-auto object-contain">
                    </span>
                </a>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleDark()"
                        :aria-label="dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        <svg x-show="!dark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="dark" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Maksimal 3 menu navigasi datar tanpa dropdown --}}
            <nav aria-label="Navigasi utama" class="grid grid-cols-3 gap-1.5 border-t border-slate-100 py-2 dark:border-slate-800">
                <a
                    href="{{ route('home') }}"
                    class="flex min-h-[44px] items-center justify-center rounded-xl px-2 text-center text-sm font-semibold transition sm:text-base {{ request()->routeIs('home', 'events.*') ? 'bg-blue-50 text-blue-800 ring-1 ring-blue-200 dark:bg-blue-900/60 dark:text-blue-100 dark:ring-blue-700' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}"
                >
                    Event
                </a>
                <a
                    href="{{ route('submit-event.create') }}"
                    class="flex min-h-[44px] items-center justify-center rounded-xl px-2 text-center text-sm font-semibold transition sm:text-base {{ request()->routeIs('submit-event.*') ? 'bg-blue-50 text-blue-800 ring-1 ring-blue-200 dark:bg-blue-900/60 dark:text-blue-100 dark:ring-blue-700' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}"
                >
                    Ajukan Event
                </a>
                <a
                    href="{{ route('status.index') }}"
                    class="flex min-h-[44px] items-center justify-center rounded-xl px-2 text-center text-sm font-semibold transition sm:text-base {{ request()->routeIs('status.*') ? 'bg-blue-50 text-blue-800 ring-1 ring-blue-200 dark:bg-blue-900/60 dark:text-blue-100 dark:ring-blue-700' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}"
                >
                    Cek Status
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-12 border-t border-slate-200 bg-white py-8 dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto max-w-5xl px-4">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center rounded-lg bg-white p-1 ring-1 ring-slate-200">
                            <img src="{{ asset('images/lombokhype-logo.png') }}" alt="Logo {{ $siteSettings['platform_name'] }}" class="h-7 w-auto object-contain">
                        </span>
                        <span class="text-base font-bold text-slate-900 dark:text-white">{{ $siteSettings['platform_name'] }}</span>
                    </div>
                    <p class="text-base text-slate-700 dark:text-slate-300">
                        Platform gratis untuk event komunitas, kampus, &amp; lomba. Dibuat oleh
                        <a href="{{ $siteSettings['creator_url'] }}" target="_blank" rel="noopener noreferrer" class="font-bold text-blue-600 underline decoration-blue-400 underline-offset-4 hover:text-blue-700 dark:text-blue-400">
                            {{ $siteSettings['creator_name'] }}
                        </a>.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-base">
                    <a href="{{ route('about') }}" class="inline-flex min-h-[44px] items-center font-medium text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">Tentang</a>
                    <a href="{{ route('terms') }}" class="inline-flex min-h-[44px] items-center font-medium text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">Syarat &amp; Ketentuan</a>
                    <a href="{{ \App\Support\PhoneHelper::waMeUrl($siteSettings['contact_whatsapp'], 'Halo admin '.$siteSettings['platform_name'].', saya ingin bertanya.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center font-medium text-slate-700 hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">Kontak WA</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
