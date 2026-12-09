<x-guest-layout>
    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Masuk Panel Admin</h1>
    <p class="mt-1 text-base text-slate-600 dark:text-slate-300">
        Khusus pengelola {{ $siteSettings['platform_name'] }}. Peserta tidak perlu login untuk mendaftar event.
    </p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    @if(session('error'))
        <div role="alert" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm font-medium text-amber-900 dark:border-amber-800 dark:bg-amber-950/50 dark:text-amber-200">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">Username atau Email Admin</label>
            <input id="email" class="input-field" type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Contoh: Abdwalid123" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">Kata Sandi</label>
            <input id="password" class="input-field" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <label for="remember_me" class="inline-flex min-h-[44px] items-center gap-2.5">
            <input id="remember_me" type="checkbox" class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-600" name="remember">
            <span class="text-base text-slate-700 dark:text-slate-300">Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn-primary w-full">
            Masuk ke Panel Admin
        </button>
    </form>
</x-guest-layout>
