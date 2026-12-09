<x-public-layout title="Cek Status Pendaftaran">
    <div class="mx-auto max-w-2xl px-4 py-8">
        <div class="card-surface p-5 sm:p-8" x-data="{ submitting: false }">
            <h1 class="text-2xl font-extrabold text-slate-900 sm:text-3xl dark:text-white">Cek Status Pendaftaran</h1>
            <p class="mt-1.5 text-base text-slate-600 dark:text-slate-300">
                Masukkan kode pendaftaran dan nomor WhatsApp yang Anda pakai saat mendaftar.
            </p>

            @if(session('success'))
                <div role="status" class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-base font-medium text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-base font-medium text-rose-900 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <form method="GET" action="{{ route('status.index') }}" @submit="submitting = true" class="mt-5 space-y-4">
                <div>
                    <label for="kode" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                        Kode Pendaftaran <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="kode"
                        name="kode"
                        type="text"
                        value="{{ $kode }}"
                        placeholder="Contoh: EVT-100101"
                        class="input-field uppercase"
                        required
                    >
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kode berawalan EVT- yang Anda terima setelah mendaftar.</p>
                </div>

                <div>
                    <label for="whatsapp" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                        Nomor WhatsApp <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="whatsapp"
                        name="whatsapp"
                        type="tel"
                        inputmode="tel"
                        value="{{ $whatsapp }}"
                        placeholder="Contoh: 081234567890"
                        class="input-field"
                        required
                    >
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Gunakan nomor WhatsApp yang sama saat mengisi formulir.</p>
                </div>

                <button type="submit" :disabled="submitting" class="btn-primary w-full">
                    <span x-show="!submitting">Cek Status Pendaftaran</span>
                    <span x-show="submitting" x-cloak>Mencari...</span>
                </button>
            </form>

            @if($lookupError)
                <div role="alert" class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-base text-amber-900 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200">
                    {{ $lookupError }}
                </div>
            @elseif($registration)
                @php
                    $meta = $registration->statusMeta();
                @endphp
                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-700 dark:bg-slate-800/60">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $registration->kode }}</span>
                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-sm font-bold {{ $meta['badge_class'] }}">
                            {{ $meta['label'] }}
                        </span>
                    </div>

                    <h2 class="mt-3 text-xl font-bold text-slate-900 dark:text-white">
                        {{ $registration->nama_tim_atau_peserta }}
                    </h2>
                    <p class="mt-1 text-base text-slate-600 dark:text-slate-300">
                        Event: <a href="{{ route('events.show', $registration->event) }}" class="font-semibold text-blue-600 underline dark:text-blue-400">{{ $registration->event->judul }}</a>
                    </p>

                    <div class="mt-4 rounded-xl bg-white p-4 text-base text-slate-800 dark:bg-slate-900 dark:text-slate-100">
                        @if($registration->status === \App\Models\Registration::STATUS_DITOLAK)
                            <p class="font-bold text-rose-700 dark:text-rose-300">
                                Ditolak (alasan: {{ $registration->alasan_ditolak ?: 'Tidak memenuhi syarat panitia' }})
                            </p>
                        @else
                            <p>{{ $meta['description'] }}</p>
                        @endif
                    </div>

                    @if($registration->status === \App\Models\Registration::STATUS_MENUNGGU_PEMBAYARAN && $registration->event->isPaid())
                        <form method="POST" action="{{ route('status.upload-proof') }}" enctype="multipart/form-data" class="mt-4 space-y-3 border-t border-slate-200 pt-4 dark:border-slate-700">
                            @csrf
                            <input type="hidden" name="kode" value="{{ $registration->kode }}">
                            <input type="hidden" name="whatsapp" value="{{ $whatsapp }}">
                            <div>
                                <label for="upload_bukti_status" class="mb-1 block text-base font-semibold text-slate-900 dark:text-white">
                                    Unggah Bukti Pembayaran (maks 3 MB)
                                </label>
                                <input id="upload_bukti_status" name="bukti_bayar" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm dark:border-slate-700 dark:bg-slate-900" required>
                            </div>
                            <button type="submit" class="btn-primary w-full">Kirim Bukti Pembayaran</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-public-layout>
