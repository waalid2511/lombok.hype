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
    <title>{{ $title }} — Admin {{ $siteSettings['platform_name'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center rounded-xl bg-white p-1 ring-1 ring-slate-200">
                        <img src="{{ asset('images/lombokhype-logo.png') }}" alt="Logo {{ $siteSettings['platform_name'] }}" class="h-8 w-auto">
                    </a>
                    <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-blue-700 dark:bg-blue-950 dark:text-blue-300">Admin</span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="btn-secondary min-h-[40px] px-3 text-sm">Lihat Situs</a>
                    <button
                        type="button"
                        @click="toggleDark()"
                        aria-label="Ubah tema gelap atau terang"
                        class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-secondary min-h-[40px] px-3 text-sm text-rose-700 dark:text-rose-300">Keluar</button>
                    </form>
                </div>
            </div>

            <nav aria-label="Menu Admin" class="flex gap-2 overflow-x-auto border-t border-slate-100 py-2 dark:border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="min-h-[44px] shrink-0 rounded-xl px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                    Dasbor
                </a>
                <a href="{{ route('admin.submissions.index') }}" class="min-h-[44px] shrink-0 rounded-xl px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.submissions.*') ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                    Antrean Pengajuan
                </a>
                <a href="{{ route('admin.events.index') }}" class="min-h-[44px] shrink-0 rounded-xl px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.events.*', 'admin.registrations.*', 'admin.brackets.*', 'admin.announcements.*') ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                    Kelola Event
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="min-h-[44px] shrink-0 rounded-xl px-4 py-2 text-sm font-semibold {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                    Pengaturan
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6">
        @if(session('success'))
            <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-base font-medium text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-900 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200">
                <p class="font-bold">Terjadi kesalahan:</p>
                <ul class="mt-1 list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
