<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — {{ $siteSettings['platform_name'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8">
        <a href="{{ route('home') }}" class="mb-6 inline-flex items-center rounded-2xl bg-white p-2.5 shadow-sm ring-1 ring-slate-200">
            <img src="{{ asset('images/lombokhype-logo.png') }}" alt="Logo {{ $siteSettings['platform_name'] }}" class="h-12 w-auto">
        </a>

        <div class="card-surface w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>

        <a href="{{ route('home') }}" class="mt-5 inline-flex min-h-[44px] items-center text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300">
            ← Kembali ke Beranda
        </a>
    </div>
</body>
</html>
