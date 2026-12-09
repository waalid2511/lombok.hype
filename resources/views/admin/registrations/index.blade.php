<x-admin-layout :title="'Peserta — '.$event->judul">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="inline-flex min-h-[44px] items-center text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300">
            ← Kembali ke Kelola Event
        </a>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Peserta: {{ $event->judul }}</h1>
            <p class="text-base text-slate-600 dark:text-slate-300">Sisa kuota: <strong>{{ $remainingSlots }}</strong> dari {{ $event->kuota }} {{ $event->isTeamEvent() ? 'tim' : 'peserta' }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.registrations.export', $event) }}" class="btn-secondary text-sm">
                Ekspor CSV / Excel
            </a>
            @if($event->pakai_bagan)
                <a href="{{ route('admin.brackets.index', $event) }}" class="btn-primary text-sm">
                    Kelola Bagan
                </a>
            @endif
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="mt-4 flex flex-wrap gap-2">
        @php
            $filters = [
                '' => 'Semua',
                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                'menunggu_pembayaran' => 'Menunggu Pembayaran',
                'terverifikasi' => 'Terverifikasi',
                'ditolak' => 'Ditolak',
            ];
        @endphp
        @foreach($filters as $key => $label)
            <a
                href="{{ route('admin.registrations.index', ['event' => $event, 'status' => $key]) }}"
                class="min-h-[44px] rounded-xl px-4 py-2 text-sm font-semibold {{ $statusFilter === $key ? 'bg-blue-600 text-white' : 'border border-slate-300 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-5 space-y-4">
        @forelse($registrations as $reg)
            @php
                $meta = $reg->statusMeta();
            @endphp
            <article class="card-surface p-5" x-data="{ showReject: false, showMembers: false }">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-lg bg-slate-100 px-2.5 py-0.5 text-sm font-bold text-slate-800 dark:bg-slate-800 dark:text-slate-200">{{ $reg->kode }}</span>
                            <span class="inline-flex rounded-full border px-3 py-0.5 text-sm font-semibold {{ $meta['badge_class'] }}">
                                {{ $meta['label'] }}
                            </span>
                            <span class="text-sm text-slate-500">{{ $reg->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>

                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $reg->nama_tim_atau_peserta }}</h2>

                        <div class="flex flex-wrap gap-x-5 gap-y-1 text-sm text-slate-700 dark:text-slate-300">
                            @if($reg->nama_ketua)
                                <span><strong>Ketua:</strong> {{ $reg->nama_ketua }}</span>
                            @endif
                            <span><strong>WhatsApp:</strong> {{ $reg->whatsapp }}</span>
                        </div>

                        @if($reg->alasan_ditolak)
                            <p class="rounded-lg bg-rose-50 px-3 py-2 text-sm font-medium text-rose-800 dark:bg-rose-950/50 dark:text-rose-200">
                                Alasan ditolak: {{ $reg->alasan_ditolak }}
                            </p>
                        @endif

                        @if($reg->members->isNotEmpty())
                            <div>
                                <button type="button" @click="showMembers = !showMembers" class="text-sm font-semibold text-blue-600 hover:underline dark:text-blue-400">
                                    <span x-show="!showMembers">Lihat Daftar Pemain ({{ $reg->members->count() }})</span>
                                    <span x-show="showMembers" x-cloak>Tutup Daftar Pemain</span>
                                </button>
                                <div x-show="showMembers" x-cloak class="mt-2 grid gap-2 sm:grid-cols-2">
                                    @foreach($reg->members as $member)
                                        <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800/60">
                                            <span class="font-bold">{{ $member->nama }}</span>
                                            <span class="text-xs uppercase text-slate-500">({{ $member->peran }})</span>
                                            @if($member->id_game || $member->nickname)
                                                <div class="text-slate-600 dark:text-slate-300">
                                                    @if($member->id_game) ID: {{ $member->id_game }} @endif
                                                    @if($member->nickname) • Nick: {{ $member->nickname }} @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 lg:w-60">
                        @if($reg->bukti_bayar_path)
                            <a href="{{ route('admin.registrations.proof', $reg) }}" target="_blank" rel="noopener noreferrer" class="btn-secondary w-full text-sm">
                                Lihat Bukti Bayar
                            </a>
                        @endif

                        @if($reg->status !== \App\Models\Registration::STATUS_TERVERIFIKASI)
                            <form method="POST" action="{{ route('admin.registrations.verify', $reg) }}">
                                @csrf
                                <button type="submit" class="btn-primary w-full text-sm">
                                    Verifikasi Peserta
                                </button>
                            </form>
                        @endif

                        @if($reg->status === \App\Models\Registration::STATUS_TERVERIFIKASI)
                            <a
                                href="{{ \App\Support\PhoneHelper::waMeUrl($reg->whatsapp, 'Halo '.$reg->nama_tim_atau_peserta.', pendaftaran Anda di event "'.$event->judul.'" (Kode: '.$reg->kode.') sudah TERVERIFIKASI di '.$siteSettings['platform_name'].'. Sampai jumpa di hari H!') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-success w-full text-sm"
                            >
                                Kirim Konfirmasi via WhatsApp
                            </a>
                        @endif

                        @if($reg->status !== \App\Models\Registration::STATUS_DITOLAK)
                            <button type="button" @click="showReject = !showReject" class="btn-secondary w-full text-sm text-rose-700 dark:text-rose-300">
                                Tolak Pendaftaran
                            </button>
                        @endif
                    </div>
                </div>

                <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.registrations.reject', $reg) }}" class="mt-4 space-y-3 border-t border-slate-200 pt-4 dark:border-slate-700">
                    @csrf
                    <div>
                        <label for="tolak_reg_{{ $reg->id }}" class="mb-1 block text-sm font-semibold">Alasan Penolakan</label>
                        <input id="tolak_reg_{{ $reg->id }}" name="alasan_ditolak" type="text" placeholder="Contoh: Bukti transfer buram / nominal kurang" class="input-field" required>
                    </div>
                    <button type="submit" class="btn-danger">Tolak Sekarang</button>
                </form>
            </article>
        @empty
            <div class="card-surface p-8 text-center text-base text-slate-500">
                Belum ada peserta pada status ini.
            </div>
        @endforelse
    </div>
</x-admin-layout>
