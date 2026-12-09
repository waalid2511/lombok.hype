<x-admin-layout title="Antrean Pengajuan Event">
    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Antrean Pengajuan Event</h1>
    <p class="mt-1 text-base text-slate-600 dark:text-slate-300">Tinjau pengajuan penyelenggara sebelum ditampilkan ke publik.</p>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.submissions.index', ['status' => 'menunggu_tinjauan']) }}" class="min-h-[44px] rounded-xl px-4 py-2 text-sm font-semibold {{ $status === 'menunggu_tinjauan' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700' }}">
            Menunggu Tinjauan
        </a>
        <a href="{{ route('admin.submissions.index', ['status' => 'disetujui']) }}" class="min-h-[44px] rounded-xl px-4 py-2 text-sm font-semibold {{ $status === 'disetujui' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700' }}">
            Disetujui
        </a>
        <a href="{{ route('admin.submissions.index', ['status' => 'ditolak']) }}" class="min-h-[44px] rounded-xl px-4 py-2 text-sm font-semibold {{ $status === 'ditolak' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700' }}">
            Ditolak
        </a>
    </div>

    <div class="mt-5 space-y-4">
        @forelse($events as $event)
            <article class="card-surface p-5" x-data="{ showReject: false }">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-slate-100 px-3 py-0.5 text-sm font-semibold text-slate-800 dark:bg-slate-800 dark:text-slate-200">
                                {{ $event->kategori }}
                            </span>
                            <span class="text-sm text-slate-500">Diajukan {{ $event->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $event->judul }}</h2>
                        <p class="text-base text-slate-700 dark:text-slate-300">{{ $event->deskripsi }}</p>

                        <div class="grid gap-2 rounded-xl bg-slate-50 p-3.5 text-sm sm:grid-cols-2 dark:bg-slate-800/60">
                            <div><strong>Penyelenggara:</strong> {{ $event->organizer?->nama ?? 'Admin' }}</div>
                            <div><strong>WhatsApp:</strong> {{ $event->organizer?->whatsapp ?? '-' }}</div>
                            <div><strong>Email:</strong> {{ $event->organizer?->email ?? '-' }}</div>
                            <div><strong>Instagram:</strong> {{ $event->organizer?->instagram_url ?? '-' }}</div>
                            <div><strong>Tanggal Mulai:</strong> {{ $event->tanggal_mulai->translatedFormat('d M Y, H:i') }} WITA</div>
                            <div><strong>Tenggat Daftar:</strong> {{ $event->tenggat_pendaftaran->translatedFormat('d M Y, H:i') }} WITA</div>
                            <div><strong>Lokasi:</strong> {{ $event->locationLabel() }}</div>
                            <div><strong>Kuota &amp; Biaya:</strong> {{ $event->kuota }} slot • {{ $event->formattedFee() }}</div>
                        </div>

                        @if($event->alasan_ditolak)
                            <p class="rounded-lg bg-rose-50 px-3 py-2 text-sm font-medium text-rose-800 dark:bg-rose-950/50 dark:text-rose-200">
                                Alasan ditolak: {{ $event->alasan_ditolak }}
                            </p>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 lg:w-56">
                        @if($event->organizer?->whatsapp)
                            <a
                                href="{{ \App\Support\PhoneHelper::waMeUrl($event->organizer->whatsapp, 'Halo '.$event->organizer->nama.', kami dari '.$siteSettings['platform_name'].' ingin mengonfirmasi pengajuan event "'.$event->judul.'".') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-secondary w-full text-sm"
                            >
                                Hubungi via WhatsApp
                            </a>
                        @endif

                        @if($event->status_pengajuan !== \App\Models\Event::APPROVAL_APPROVED)
                            <form method="POST" action="{{ route('admin.submissions.approve', $event) }}">
                                @csrf
                                <button type="submit" class="btn-primary w-full text-sm">
                                    Setujui &amp; Tayangkan
                                </button>
                            </form>
                        @endif

                        @if($event->status_pengajuan !== \App\Models\Event::APPROVAL_REJECTED)
                            <button type="button" @click="showReject = !showReject" class="btn-secondary w-full text-sm text-rose-700 dark:text-rose-300">
                                Tolak Pengajuan
                            </button>
                        @endif

                        <a href="{{ route('admin.events.edit', $event) }}" class="btn-secondary w-full text-sm">
                            Sunting Detail
                        </a>
                    </div>
                </div>

                <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.submissions.reject', $event) }}" class="mt-4 space-y-3 border-t border-slate-200 pt-4 dark:border-slate-700">
                    @csrf
                    <div>
                        <label for="tolak_{{ $event->id }}" class="mb-1 block text-sm font-semibold">Alasan Penolakan</label>
                        <input id="tolak_{{ $event->id }}" name="alasan_ditolak" type="text" placeholder="Contoh: Tautan Instagram tidak aktif / info lokasi kurang jelas" class="input-field" required>
                    </div>
                    <button type="submit" class="btn-danger">Kirim Penolakan</button>
                </form>
            </article>
        @empty
            <div class="card-surface p-8 text-center text-base text-slate-500 dark:text-slate-400">
                Belum ada pengajuan pada kategori ini.
            </div>
        @endforelse
    </div>
</x-admin-layout>
