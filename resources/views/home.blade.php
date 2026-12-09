<x-public-layout>
    {{-- Hero --}}
    <section class="border-b border-slate-200 bg-white py-8 sm:py-12 dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto max-w-5xl px-4">
            <div class="max-w-2xl space-y-4">
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Temukan &amp; Ikuti Event Komunitas di Lombok
                </h1>
                <p class="text-base text-slate-600 sm:text-lg dark:text-slate-300">
                    Daftar turnamen esports, lomba olahraga, atau kumpul komunitas tanpa perlu buat akun. Panitia juga bisa pasang event secara gratis.
                </p>
                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <a href="#daftar-event" class="btn-primary w-full sm:w-auto">
                        Lihat Event
                    </a>
                    <a href="{{ route('submit-event.create') }}" class="btn-secondary w-full sm:w-auto">
                        Ajukan Event
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter & Pencarian --}}
    <section id="daftar-event" class="mx-auto max-w-5xl px-4 pt-8">
        <form method="GET" action="{{ route('home') }}" class="card-surface p-4 sm:p-5">
            <div class="grid gap-3 sm:grid-cols-12 sm:items-end">
                <div class="sm:col-span-5">
                    <label for="cari" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Cari event
                    </label>
                    <input
                        id="cari"
                        name="cari"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Contoh: Mobile Legends, lari, Mataram..."
                        class="input-field"
                    >
                </div>

                <div class="sm:col-span-3">
                    <label for="kategori" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Kategori
                    </label>
                    <select id="kategori" name="kategori" class="input-field">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Status
                    </label>
                    <select id="status" name="status" class="input-field">
                        <option value="">Semua</option>
                        @foreach($statusOptions as $key => $label)
                            <option value="{{ $key }}" @selected($statusFilter === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 sm:col-span-2">
                    <button type="submit" class="btn-primary w-full">
                        Cari
                    </button>
                    @if($search !== '' || $kategori !== '' || $statusFilter !== '')
                        <a href="{{ route('home') }}" class="btn-secondary shrink-0 px-3" title="Reset pencarian">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Daftar Event --}}
        <div class="mt-6">
            @if($events->isEmpty())
                <div class="card-surface px-6 py-12 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    @if($search !== '' || $kategori !== '' || $statusFilter !== '')
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Tidak ada event yang cocok</h2>
                        <p class="mx-auto mt-2 max-w-md text-base text-slate-600 dark:text-slate-300">
                            Coba ganti kata kunci atau tampilkan semua kategori agar event lainnya terlihat.
                        </p>
                        <div class="mt-5">
                            <a href="{{ route('home') }}" class="btn-primary">Tampilkan Semua Event</a>
                        </div>
                    @else
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Belum ada event yang dibuka</h2>
                        <p class="mx-auto mt-2 max-w-md text-base text-slate-600 dark:text-slate-300">
                            Belum ada event yang dibuka. Jadilah yang pertama, ajukan eventmu!
                        </p>
                        <div class="mt-5">
                            <a href="{{ route('submit-event.create') }}" class="btn-primary">Ajukan Event</a>
                        </div>
                    @endif
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-2">
                    @foreach($events as $event)
                        @php
                            $meta = $event->statusMeta();
                            $sisaSlot = $event->remainingSlots();
                        @endphp
                        <article class="card-surface flex flex-col overflow-hidden transition hover:border-blue-300 dark:hover:border-blue-700">
                            <a href="{{ route('events.show', $event) }}" class="block aspect-video w-full overflow-hidden bg-slate-200 dark:bg-slate-800">
                                <img
                                    src="{{ $event->posterUrl() }}"
                                    alt="Poster {{ $event->judul }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-300 hover:scale-[1.02]"
                                >
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-status-badge :status-meta="$meta" />
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-sm font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $event->kategori }}
                                    </span>
                                </div>

                                <h2 class="mt-3 text-xl font-bold leading-snug text-slate-900 dark:text-white">
                                    <a href="{{ route('events.show', $event) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                        {{ $event->judul }}
                                    </a>
                                </h2>

                                <dl class="mt-3 space-y-1.5 text-base text-slate-600 dark:text-slate-300">
                                    <div class="flex items-start gap-2">
                                        <dt class="sr-only">Tanggal</dt>
                                        <svg class="mt-1 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <dd>{{ $event->tanggal_mulai->translatedFormat('d M Y, H:i') }} WITA</dd>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <dt class="sr-only">Lokasi</dt>
                                        <svg class="mt-1 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <dd>{{ $event->locationLabel() }}</dd>
                                    </div>
                                </dl>

                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-base dark:border-slate-800">
                                    <div>
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $event->formattedFee() }}</span>
                                        <span class="block text-sm text-slate-500 dark:text-slate-400">
                                            Sisa {{ $sisaSlot }} dari {{ $event->kuota }} {{ $event->isTeamEvent() ? 'tim' : 'slot' }}
                                        </span>
                                    </div>

                                    <a href="{{ route('events.show', $event) }}" class="btn-secondary">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Ajakan bawah --}}
        <div class="mt-10 rounded-2xl border border-blue-200 bg-blue-50/70 p-6 text-center dark:border-blue-900 dark:bg-blue-950/30">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                Punya event? Daftarkan gratis di sini.
            </h2>
            <p class="mx-auto mt-1.5 max-w-lg text-base text-slate-600 dark:text-slate-300">
                Cocok untuk panitia lomba sekolah, UKM kampus, turnamen esports, dan kegiatan komunitas lainnya.
            </p>
            <div class="mt-4">
                <a href="{{ route('submit-event.create') }}" class="btn-primary">
                    Ajukan Event Gratis
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
