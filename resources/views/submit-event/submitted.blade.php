<x-public-layout title="Pengajuan Event Diterima">
    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="card-surface p-6 text-center sm:p-8">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl dark:text-white">
                Pengajuan Event Berhasil Dikirim!
            </h1>
            <p class="mt-3 text-base text-slate-700 dark:text-slate-300">
                Event Anda sedang kami tinjau. Kami akan menghubungi lewat WhatsApp.
            </p>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Demi mencegah spam dan penipuan, event tidak langsung tayang sebelum disetujui oleh admin.
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('home') }}" class="btn-primary">Kembali ke Daftar Event</a>
                <a href="{{ route('submit-event.create') }}" class="btn-secondary">Ajukan Event Lainnya</a>
            </div>
        </div>
    </div>
</x-public-layout>
