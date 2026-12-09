<x-public-layout :title="$event->judul" :description="Str::limit(strip_tags($event->deskripsi), 150)">
    <div
        class="mx-auto max-w-4xl px-4 pb-28 pt-5 sm:pb-12"
        x-data="{
            tab: 'info',
            activeRound: {{ $matchesByRound->keys()->first() ?? 1 }},
            copied: false,
            shareUrl: '{{ route('events.show', $event) }}',
            copyLink() {
                navigator.clipboard.writeText(this.shareUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                });
            }
        }"
    >
        <div class="mb-4">
            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Semua Event
            </a>
        </div>

        {{-- Header Event --}}
        <section class="card-surface overflow-hidden">
            <div class="aspect-video w-full bg-slate-200 dark:bg-slate-800">
                <img src="{{ $event->posterUrl() }}" alt="Poster {{ $event->judul }}" class="h-full w-full object-cover">
            </div>

            <div class="p-5 sm:p-7">
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status-meta="$statusMeta" />
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        {{ $event->kategori }} • {{ $event->isTeamEvent() ? 'Lomba Tim' : 'Perorangan' }}
                    </span>
                </div>

                <h1 class="mt-3 text-2xl font-extrabold leading-tight text-slate-900 sm:text-3xl dark:text-white">
                    {{ $event->judul }}
                </h1>

                @if($event->organizer)
                    <p class="mt-1.5 text-base text-slate-600 dark:text-slate-300">
                        Diselenggarakan oleh <span class="font-semibold text-slate-900 dark:text-white">{{ $event->organizer->nama }}</span>
                    </p>
                @endif

                <div class="mt-5 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 dark:bg-slate-800/60">
                    <div>
                        <span class="block text-sm text-slate-500 dark:text-slate-400">Waktu Pelaksanaan</span>
                        <span class="font-semibold text-slate-900 dark:text-white">
                            {{ $event->tanggal_mulai->translatedFormat('d M Y, H:i') }} WITA
                        </span>
                    </div>
                    <div>
                        <span class="block text-sm text-slate-500 dark:text-slate-400">Lokasi</span>
                        <span class="font-semibold text-slate-900 dark:text-white">{{ $event->locationLabel() }}</span>
                    </div>
                    <div>
                        <span class="block text-sm text-slate-500 dark:text-slate-400">Biaya Pendaftaran</span>
                        <span class="font-bold text-slate-900 dark:text-white">{{ $event->formattedFee() }}</span>
                    </div>
                    <div>
                        <span class="block text-sm text-slate-500 dark:text-slate-400">Sisa Kuota</span>
                        <span class="font-semibold text-slate-900 dark:text-white">
                            {{ $remainingSlots }} dari {{ $event->kuota }} {{ $event->isTeamEvent() ? 'tim' : 'peserta' }}
                        </span>
                    </div>
                </div>

                {{-- Hitung Mundur Tenggat --}}
                <div
                    class="mt-4 rounded-xl border border-slate-200 px-4 py-3 text-base dark:border-slate-700"
                    x-data="{
                        deadline: {{ $event->tenggat_pendaftaran->timestamp * 1000 }},
                        text: '',
                        tick() {
                            const diff = this.deadline - Date.now();
                            if (diff <= 0) {
                                this.text = 'Tenggat pendaftaran telah berakhir';
                                return;
                            }
                            const days = Math.floor(diff / 86400000);
                            const hours = Math.floor((diff % 86400000) / 3600000);
                            const mins = Math.floor((diff % 3600000) / 60000);
                            this.text = (days > 0 ? days + ' hari ' : '') + hours + ' jam ' + mins + ' menit lagi';
                        }
                    }"
                    x-init="tick(); setInterval(() => tick(), 30000)"
                >
                    <span class="text-sm text-slate-500 dark:text-slate-400">Batas akhir pendaftaran:</span>
                    <div class="font-semibold text-slate-900 dark:text-white">
                        {{ $event->tenggat_pendaftaran->translatedFormat('d M Y, H:i') }} WITA
                        <span class="ml-1 text-sm font-medium text-blue-600 dark:text-blue-400" x-text="'(' + text + ')'"></span>
                    </div>
                </div>

                {{-- Tombol Bagikan & CTA Desktop --}}
                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <a
                            href="https://wa.me/?text={{ rawurlencode('Yuk ikut '.$event->judul.' di LombokHype: '.route('events.show', $event)) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-secondary text-sm sm:text-base"
                        >
                            Bagikan ke WhatsApp
                        </a>
                        <button type="button" @click="copyLink()" class="btn-secondary text-sm sm:text-base">
                            <span x-show="!copied">Salin Tautan</span>
                            <span x-show="copied" x-cloak class="text-emerald-700 dark:text-emerald-300">Tautan Disalin!</span>
                        </button>
                    </div>

                    <div class="hidden md:block">
                        @if($event->canRegister())
                            <a href="{{ route('events.register.create', $event) }}" class="btn-primary px-7">
                                Daftar Sekarang
                            </a>
                        @else
                            <button type="button" disabled class="btn-primary px-7">
                                {{ $statusMeta['label'] }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Tab Bagian --}}
        <div class="mt-6">
            <div role="tablist" aria-label="Bagian detail event" class="flex gap-2 overflow-x-auto pb-2">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'info'"
                    @click="tab = 'info'"
                    :class="tab === 'info' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700'"
                    class="min-h-[44px] shrink-0 rounded-xl border px-4 py-2 text-base font-semibold transition"
                >
                    Informasi
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'peserta'"
                    @click="tab = 'peserta'"
                    :class="tab === 'peserta' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700'"
                    class="min-h-[44px] shrink-0 rounded-xl border px-4 py-2 text-base font-semibold transition"
                >
                    Peserta ({{ $verifiedParticipants->count() }})
                </button>
                @if($event->pakai_bagan)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="tab === 'bagan'"
                        @click="tab = 'bagan'"
                        :class="tab === 'bagan' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700'"
                        class="min-h-[44px] shrink-0 rounded-xl border px-4 py-2 text-base font-semibold transition"
                    >
                        Bagan &amp; Jadwal
                    </button>
                @endif
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'pengumuman'"
                    @click="tab = 'pengumuman'"
                    :class="tab === 'pengumuman' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700'"
                    class="min-h-[44px] shrink-0 rounded-xl border px-4 py-2 text-base font-semibold transition"
                >
                    Pengumuman ({{ $event->announcements->count() }})
                </button>
            </div>

            {{-- Tab: Informasi --}}
            <section x-show="tab === 'info'" class="card-surface mt-3 space-y-6 p-5 sm:p-7">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Deskripsi Event</h2>
                    <div class="mt-2 whitespace-pre-line text-base text-slate-700 dark:text-slate-300">{{ $event->deskripsi }}</div>
                </div>

                @if($event->aturan)
                    <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Aturan Singkat</h2>
                        <div class="mt-2 whitespace-pre-line text-base text-slate-700 dark:text-slate-300">{{ $event->aturan }}</div>
                    </div>
                @endif

                @if($event->hadiah)
                    <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Hadiah &amp; Benefit</h2>
                        <div class="mt-2 whitespace-pre-line text-base text-slate-700 dark:text-slate-300">{{ $event->hadiah }}</div>
                    </div>
                @endif

                @if($event->kontak_panitia)
                    <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Kontak Panitia</h2>
                        <p class="mt-2 text-base text-slate-700 dark:text-slate-300">{{ $event->kontak_panitia }}</p>
                    </div>
                @endif
            </section>

            {{-- Tab: Peserta Terdaftar (Hanya nama tim/peserta terverifikasi, tanpa WA/ID game) --}}
            <section x-show="tab === 'peserta'" x-cloak class="card-surface mt-3 p-5 sm:p-7">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ $event->isTeamEvent() ? 'Daftar Tim Terverifikasi' : 'Daftar Peserta Terverifikasi' }}
                </h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Demi privasi, hanya nama {{ $event->isTeamEvent() ? 'tim' : 'peserta' }} yang sudah diverifikasi panitia yang tampil di halaman publik.
                </p>

                @if($verifiedParticipants->isEmpty())
                    <p class="mt-4 rounded-xl bg-slate-50 p-4 text-base text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        Belum ada peserta terverifikasi. Jadilah yang pertama mendaftar!
                    </p>
                @else
                    <ol class="mt-4 grid gap-2.5 sm:grid-cols-2">
                        @foreach($verifiedParticipants as $index => $participant)
                            <li class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 dark:border-slate-800">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-sm font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                    {{ $index + 1 }}
                                </span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $participant->nama_tim_atau_peserta }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            {{-- Tab: Bagan & Jadwal (Tampilan Per Babak Ramah HP) --}}
            @if($event->pakai_bagan)
                <section x-show="tab === 'bagan'" x-cloak class="card-surface mt-3 p-5 sm:p-7">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Bagan &amp; Jadwal Pertandingan</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Pilih babak di bawah untuk melihat pasangan tanding dan skor tanpa perlu menggeser layar.
                    </p>

                    @if($matchesByRound->isEmpty())
                        <p class="mt-4 rounded-xl bg-slate-50 p-4 text-base text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            Bagan pertandingan belum dibuat oleh panitia. Pantau terus halaman ini menjelang hari H.
                        </p>
                    @else
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($matchesByRound as $roundNumber => $roundMatches)
                                <button
                                    type="button"
                                    @click="activeRound = {{ $roundNumber }}"
                                    :class="activeRound === {{ $roundNumber }} ? 'bg-slate-900 text-white dark:bg-blue-600' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200'"
                                    class="min-h-[44px] rounded-xl px-4 py-2 text-sm font-semibold transition"
                                >
                                    {{ $roundMatches->first()->nama_babak }}
                                </button>
                            @endforeach
                        </div>

                        @foreach($matchesByRound as $roundNumber => $roundMatches)
                            <div x-show="activeRound === {{ $roundNumber }}" class="mt-4 space-y-3">
                                @foreach($roundMatches as $match)
                                    <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                                        <div class="mb-2 flex items-center justify-between text-sm text-slate-500 dark:text-slate-400">
                                            <span>Partai #{{ $match->urutan }}</span>
                                            <span>
                                                @if($match->jadwal)
                                                    {{ $match->jadwal->translatedFormat('d M, H:i') }} WITA
                                                @elseif($match->is_bye)
                                                    Lolos Otomatis (Bye)
                                                @else
                                                    Jadwal menyusul
                                                @endif
                                            </span>
                                        </div>

                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between rounded-lg px-3 py-2 {{ $match->winner_registration_id && $match->winner_registration_id === $match->registration_a_id ? 'bg-emerald-50 font-bold text-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-100' : 'bg-slate-50 text-slate-900 dark:bg-slate-800 dark:text-slate-100' }}">
                                                <span>{{ $match->registrationA?->nama_tim_atau_peserta ?? 'Menunggu Pemenang' }}</span>
                                                <span class="text-base font-bold">{{ $match->skor_a ?? '-' }}</span>
                                            </div>
                                            <div class="flex items-center justify-between rounded-lg px-3 py-2 {{ $match->winner_registration_id && $match->winner_registration_id === $match->registration_b_id ? 'bg-emerald-50 font-bold text-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-100' : 'bg-slate-50 text-slate-900 dark:bg-slate-800 dark:text-slate-100' }}">
                                                <span>{{ $match->is_bye ? '— (Bye)' : ($match->registrationB?->nama_tim_atau_peserta ?? 'Menunggu Pemenang') }}</span>
                                                <span class="text-base font-bold">{{ $match->is_bye ? '-' : ($match->skor_b ?? '-') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                </section>
            @endif

            {{-- Tab: Pengumuman --}}
            <section x-show="tab === 'pengumuman'" x-cloak class="card-surface mt-3 p-5 sm:p-7">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengumuman Panitia</h2>
                @if($event->announcements->isEmpty())
                    <p class="mt-4 rounded-xl bg-slate-50 p-4 text-base text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        Belum ada pengumuman terbaru dari panitia.
                    </p>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach($event->announcements as $announcement)
                            <article class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($announcement->is_pinned)
                                        <span class="rounded-md bg-blue-50 px-2 py-0.5 text-xs font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">Disematkan</span>
                                    @endif
                                    <span class="text-sm text-slate-500 dark:text-slate-400">{{ $announcement->created_at->translatedFormat('d M Y, H:i') }} WITA</span>
                                </div>
                                <h3 class="mt-1.5 text-base font-bold text-slate-900 dark:text-white">{{ $announcement->judul }}</h3>
                                <p class="mt-1 whitespace-pre-line text-base text-slate-700 dark:text-slate-300">{{ $announcement->isi }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- Kredit Pembuat di Halaman Detail --}}
        <div class="mt-8 rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-center text-base text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
            Dipublikasikan lewat <strong>{{ $siteSettings['platform_name'] }}</strong>, dibuat oleh
            <a href="{{ $siteSettings['creator_url'] }}" target="_blank" rel="noopener noreferrer" class="font-bold text-blue-600 underline underline-offset-4 dark:text-blue-400">
                {{ $siteSettings['creator_name'] }}
            </a>.
        </div>
    </div>

    {{-- Sticky Bottom Bar di HP --}}
    <div class="fixed inset-x-0 bottom-0 z-20 border-t border-slate-200 bg-white/95 p-3 backdrop-blur md:hidden dark:border-slate-800 dark:bg-slate-900/95">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-3">
            <div>
                <span class="block text-xs text-slate-500 dark:text-slate-400">Biaya Daftar</span>
                <span class="text-base font-bold text-slate-900 dark:text-white">{{ $event->formattedFee() }}</span>
            </div>
            @if($event->canRegister())
                <a href="{{ route('events.register.create', $event) }}" class="btn-primary flex-1">
                    Daftar Sekarang
                </a>
            @else
                <button type="button" disabled class="btn-primary flex-1">
                    {{ $statusMeta['label'] }}
                </button>
            @endif
        </div>
    </div>
</x-public-layout>
