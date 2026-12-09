<x-admin-layout title="Kelola Event">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Kelola Event</h1>
            <p class="text-base text-slate-600 dark:text-slate-300">Buat, sunting, kelola peserta, pengumuman, dan bagan tiap event.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn-primary">+ Buat Event Baru</a>
    </div>

    <div class="mt-5 space-y-4">
        @forelse($events as $event)
            @php
                $meta = $event->statusMeta();
            @endphp
            <article class="card-surface p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status-meta="$meta" />
                            <span class="rounded-lg bg-slate-100 px-2.5 py-0.5 text-sm font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                {{ $event->status_pengajuan === 'disetujui' ? 'Tayang' : ($event->status_pengajuan === 'menunggu_tinjauan' ? 'Menunggu Tinjauan' : 'Ditolak') }}
                            </span>
                            <span class="text-sm text-slate-500">{{ $event->kategori }}</span>
                        </div>

                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $event->judul }}</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300">
                            {{ $event->tanggal_mulai->translatedFormat('d M Y, H:i') }} WITA •
                            Terverifikasi: <strong>{{ $event->verified_count }}/{{ $event->kuota }}</strong> •
                            Menunggu verifikasi: <strong>{{ $event->pending_count }}</strong> •
                            {{ $event->formattedFee() }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.registrations.index', $event) }}" class="btn-primary min-h-[42px] px-4 text-sm">
                            Peserta ({{ $event->verified_count + $event->pending_count }})
                        </a>
                        @if($event->pakai_bagan)
                            <a href="{{ route('admin.brackets.index', $event) }}" class="btn-secondary min-h-[42px] px-4 text-sm">
                                Bagan &amp; Jadwal
                            </a>
                        @endif
                        <a href="{{ route('admin.announcements.index', $event) }}" class="btn-secondary min-h-[42px] px-4 text-sm">
                            Pengumuman
                        </a>
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn-secondary min-h-[42px] px-4 text-sm">
                            Sunting
                        </a>
                        <form method="POST" action="{{ route('admin.events.toggle-registration', $event) }}">
                            @csrf
                            <button type="submit" class="btn-secondary min-h-[42px] px-4 text-sm">
                                {{ $event->pendaftaran_dibuka_manual ? 'Tutup Daftar' : 'Buka Daftar' }}
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="card-surface p-8 text-center text-base text-slate-500">
                Belum ada event. Klik "+ Buat Event Baru" untuk memulai.
            </div>
        @endforelse
    </div>
</x-admin-layout>
