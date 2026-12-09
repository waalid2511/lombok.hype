<x-public-layout title="Pendaftaran Berhasil">
    <div
        class="mx-auto max-w-2xl px-4 py-8"
        x-data="{
            copied: false,
            code: '{{ $registration->kode }}',
            copyCode() {
                navigator.clipboard.writeText(this.code).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                });
            }
        }"
    >
        <div class="card-surface p-6 text-center sm:p-8">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold text-slate-900 sm:text-3xl dark:text-white">
                Pendaftaran Berhasil Dikirim!
            </h1>
            <p class="mt-2 text-base text-slate-600 dark:text-slate-300">
                Simpan kode pendaftaran di bawah ini untuk mengecek status verifikasi Anda kapan saja.
            </p>

            {{-- Kode Pendaftaran Besar --}}
            <div class="mt-6 rounded-2xl border-2 border-dashed border-blue-300 bg-blue-50/70 p-5 dark:border-blue-800 dark:bg-blue-950/40">
                <span class="block text-sm font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-300">Kode Pendaftaran Anda</span>
                <div class="mt-1 text-3xl font-extrabold tracking-widest text-slate-900 sm:text-4xl dark:text-white">
                    {{ $registration->kode }}
                </div>
                <button type="button" @click="copyCode()" class="btn-secondary mt-4">
                    <span x-show="!copied">Salin Kode</span>
                    <span x-show="copied" x-cloak class="text-emerald-700 dark:text-emerald-300">Kode Disalin!</span>
                </button>
            </div>

            {{-- Ringkasan Data --}}
            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-left dark:border-slate-700 dark:bg-slate-800/60">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Ringkasan Pendaftaran</h2>
                <dl class="mt-3 space-y-2 text-base">
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Event</dt>
                        <dd class="text-right font-semibold text-slate-900 dark:text-white">{{ $event->judul }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">{{ $event->isTeamEvent() ? 'Nama Tim' : 'Nama Peserta' }}</dt>
                        <dd class="text-right font-semibold text-slate-900 dark:text-white">{{ $registration->nama_tim_atau_peserta }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Status</dt>
                        <dd>
                            <span class="inline-flex rounded-full border px-3 py-0.5 text-sm font-semibold {{ $statusMeta['badge_class'] }}">
                                {{ $statusMeta['label'] }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Langkah Selanjutnya --}}
            <div class="mt-5 rounded-xl border border-slate-200 p-4 text-left dark:border-slate-700">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Langkah Selanjutnya</h2>
                <ol class="mt-2 list-decimal space-y-1.5 pl-5 text-base text-slate-700 dark:text-slate-300">
                    <li>Panitia akan memeriksa data{{ $event->isPaid() ? ' dan bukti pembayaran' : '' }} Anda.</li>
                    <li>Buka menu <strong>Cek Status</strong> dengan kode <strong>{{ $registration->kode }}</strong> dan nomor WhatsApp Anda.</li>
                    <li>Setelah status menjadi <strong>Terverifikasi</strong>, nama Anda otomatis muncul di halaman event.</li>
                </ol>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a
                    href="https://wa.me/?text={{ rawurlencode('Saya baru saja mendaftar '.$event->judul.' di '.$siteSettings['platform_name'].' dengan kode '.$registration->kode.'. Cek info event: '.route('events.show', $event)) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-primary flex-1"
                >
                    Bagikan ke WhatsApp
                </a>
                <a href="{{ route('status.index', ['kode' => $registration->kode]) }}" class="btn-secondary flex-1">
                    Cek Status Sekarang
                </a>
            </div>
        </div>
    </div>
</x-public-layout>
