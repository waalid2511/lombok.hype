<x-admin-layout title="Dasbor">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Dasbor Admin</h1>
            <p class="text-base text-slate-600 dark:text-slate-300">Ringkasan aktivitas {{ $siteSettings['platform_name'] }} hari ini.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn-primary">+ Buat Event Baru</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.submissions.index') }}" class="card-surface p-5 transition hover:border-blue-300">
            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Pengajuan Menunggu Tinjauan</span>
            <p class="mt-2 text-3xl font-extrabold text-amber-600 dark:text-amber-400">{{ $pendingEventsCount }}</p>
            <span class="mt-1 inline-block text-sm font-semibold text-blue-600 dark:text-blue-400">Lihat Antrean →</span>
        </a>

        <div class="card-surface p-5">
            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Pembayaran Menunggu Verifikasi</span>
            <p class="mt-2 text-3xl font-extrabold text-sky-600 dark:text-sky-400">{{ $pendingRegistrationsCount }}</p>
            <span class="mt-1 inline-block text-sm text-slate-500 dark:text-slate-400">Periksa di Kelola Event</span>
        </div>

        <div class="card-surface p-5">
            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Event Aktif Tayang</span>
            <p class="mt-2 text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $activeEventsCount }}</p>
            <span class="mt-1 inline-block text-sm text-slate-500 dark:text-slate-400">Disetujui &amp; belum selesai</span>
        </div>

        <div class="card-surface p-5">
            <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Peserta Terverifikasi</span>
            <p class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $totalParticipantsCount }}</p>
            <span class="mt-1 inline-block text-sm text-slate-500 dark:text-slate-400">Di seluruh event</span>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengajuan Terbaru</h2>
                <a href="{{ route('admin.submissions.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">Semua</a>
            </div>
            @if($recentSubmissions->isEmpty())
                <p class="mt-4 text-base text-slate-500 dark:text-slate-400">Tidak ada pengajuan baru yang menunggu tinjauan.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach($recentSubmissions as $sub)
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                            <p class="font-bold text-slate-900 dark:text-white">{{ $sub->judul }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-300">Oleh {{ $sub->organizer?->nama ?? '-' }} • {{ $sub->kategori }}</p>
                            <a href="{{ route('admin.submissions.index') }}" class="mt-2 inline-block text-sm font-semibold text-blue-600 hover:underline">Tinjau Sekarang →</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card-surface p-5">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pendaftaran Menunggu Verifikasi</h2>
            @if($recentPendingPayments->isEmpty())
                <p class="mt-4 text-base text-slate-500 dark:text-slate-400">Semua pendaftaran sudah diverifikasi.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach($recentPendingPayments as $reg)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">{{ $reg->nama_tim_atau_peserta }} <span class="text-xs font-normal text-slate-500">({{ $reg->kode }})</span></p>
                                <p class="text-sm text-slate-600 dark:text-slate-300">{{ $reg->event->judul }}</p>
                            </div>
                            <a href="{{ route('admin.registrations.index', $reg->event) }}" class="btn-secondary min-h-[40px] shrink-0 px-3 text-sm">
                                Periksa
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
