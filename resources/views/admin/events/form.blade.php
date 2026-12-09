<x-admin-layout :title="$event->exists ? 'Sunting Event' : 'Buat Event Baru'">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="inline-flex min-h-[44px] items-center text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300">
            ← Kembali ke Kelola Event
        </a>
    </div>

    <div class="card-surface max-w-3xl p-5 sm:p-7">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">
            {{ $event->exists ? 'Sunting: '.$event->judul : 'Buat Event Baru' }}
        </h1>

        <form
            method="POST"
            action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-5"
        >
            @csrf
            @if($event->exists)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="judul" class="mb-1 block text-sm font-semibold">Nama Event *</label>
                    <input id="judul" name="judul" type="text" value="{{ old('judul', $event->judul) }}" class="input-field" required>
                </div>

                <div>
                    <label for="kategori" class="mb-1 block text-sm font-semibold">Kategori *</label>
                    <select id="kategori" name="kategori" class="input-field">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('kategori', $event->kategori) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="organizer_id" class="mb-1 block text-sm font-semibold">Penyelenggara (opsional)</label>
                    <select id="organizer_id" name="organizer_id" class="input-field">
                        <option value="">Event Resmi {{ $siteSettings['platform_name'] }}</option>
                        @foreach($organizers as $org)
                            <option value="{{ $org->id }}" @selected((int) old('organizer_id', $event->organizer_id) === $org->id)>{{ $org->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="deskripsi" class="mb-1 block text-sm font-semibold">Deskripsi Event *</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="input-field min-h-[110px]" required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="aturan" class="mb-1 block text-sm font-semibold">Aturan</label>
                    <textarea id="aturan" name="aturan" rows="3" class="input-field min-h-[90px]">{{ old('aturan', $event->aturan) }}</textarea>
                </div>
                <div>
                    <label for="hadiah" class="mb-1 block text-sm font-semibold">Hadiah &amp; Benefit</label>
                    <textarea id="hadiah" name="hadiah" rows="3" class="input-field min-h-[90px]">{{ old('hadiah', $event->hadiah) }}</textarea>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="tanggal_mulai" class="mb-1 block text-sm font-semibold">Tanggal Mulai *</label>
                    <input id="tanggal_mulai" name="tanggal_mulai" type="datetime-local" value="{{ old('tanggal_mulai', $event->tanggal_mulai?->format('Y-m-d\TH:i')) }}" class="input-field" required>
                </div>
                <div>
                    <label for="tanggal_selesai" class="mb-1 block text-sm font-semibold">Tanggal Selesai *</label>
                    <input id="tanggal_selesai" name="tanggal_selesai" type="datetime-local" value="{{ old('tanggal_selesai', $event->tanggal_selesai?->format('Y-m-d\TH:i')) }}" class="input-field" required>
                </div>
                <div>
                    <label for="tenggat_pendaftaran" class="mb-1 block text-sm font-semibold">Tenggat Pendaftaran *</label>
                    <input id="tenggat_pendaftaran" name="tenggat_pendaftaran" type="datetime-local" value="{{ old('tenggat_pendaftaran', $event->tenggat_pendaftaran?->format('Y-m-d\TH:i')) }}" class="input-field" required>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="lokasi" class="mb-1 block text-sm font-semibold">Lokasi (kosongkan jika Online)</label>
                    <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $event->lokasi) }}" class="input-field">
                </div>
                <div>
                    <label for="kontak_panitia" class="mb-1 block text-sm font-semibold">Kontak Panitia Publik</label>
                    <input id="kontak_panitia" name="kontak_panitia" type="text" value="{{ old('kontak_panitia', $event->kontak_panitia) }}" placeholder="Contoh: Instagram @komunitas" class="input-field">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-4">
                <div>
                    <label for="tipe_pendaftaran" class="mb-1 block text-sm font-semibold">Tipe Daftar</label>
                    <select id="tipe_pendaftaran" name="tipe_pendaftaran" class="input-field">
                        <option value="tim" @selected(old('tipe_pendaftaran', $event->tipe_pendaftaran) === 'tim')>Tim</option>
                        <option value="perorangan" @selected(old('tipe_pendaftaran', $event->tipe_pendaftaran) === 'perorangan')>Perorangan</option>
                    </select>
                </div>
                <div>
                    <label for="min_anggota" class="mb-1 block text-sm font-semibold">Min Anggota</label>
                    <input id="min_anggota" name="min_anggota" type="number" min="1" value="{{ old('min_anggota', $event->min_anggota) }}" class="input-field">
                </div>
                <div>
                    <label for="max_anggota" class="mb-1 block text-sm font-semibold">Maks Anggota</label>
                    <input id="max_anggota" name="max_anggota" type="number" min="1" value="{{ old('max_anggota', $event->max_anggota) }}" class="input-field">
                </div>
                <div>
                    <label for="max_cadangan" class="mb-1 block text-sm font-semibold">Cadangan</label>
                    <input id="max_cadangan" name="max_cadangan" type="number" min="0" value="{{ old('max_cadangan', $event->max_cadangan) }}" class="input-field">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="kuota" class="mb-1 block text-sm font-semibold">Kuota *</label>
                    <input id="kuota" name="kuota" type="number" min="1" value="{{ old('kuota', $event->kuota) }}" class="input-field" required>
                </div>
                <div>
                    <label for="biaya" class="mb-1 block text-sm font-semibold">Biaya (Rp, 0 jika gratis)</label>
                    <input id="biaya" name="biaya" type="number" min="0" value="{{ old('biaya', $event->biaya) }}" class="input-field">
                </div>
            </div>

            <div>
                <label for="instruksi_pembayaran" class="mb-1 block text-sm font-semibold">Instruksi Pembayaran (Rekening / E-Wallet)</label>
                <textarea id="instruksi_pembayaran" name="instruksi_pembayaran" rows="2" class="input-field min-h-[80px]">{{ old('instruksi_pembayaran', $event->instruksi_pembayaran) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="poster" class="mb-1 block text-sm font-semibold">Poster Baru (maks 3 MB)</label>
                    <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                </div>
                <div>
                    <label for="qris" class="mb-1 block text-sm font-semibold">Gambar QRIS Baru (maks 3 MB)</label>
                    <input id="qris" name="qris" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                </div>
            </div>

            <div class="flex flex-wrap gap-5 pt-2">
                <label class="inline-flex min-h-[44px] items-center gap-2">
                    <input type="checkbox" name="is_online" value="1" @checked(old('is_online', $event->is_online)) class="h-5 w-5 rounded border-slate-300 text-blue-600">
                    <span>Event Online</span>
                </label>
                <label class="inline-flex min-h-[44px] items-center gap-2">
                    <input type="checkbox" name="pakai_bagan" value="1" @checked(old('pakai_bagan', $event->pakai_bagan)) class="h-5 w-5 rounded border-slate-300 text-blue-600">
                    <span>Aktifkan Bagan Pertandingan</span>
                </label>
                <label class="inline-flex min-h-[44px] items-center gap-2">
                    <input type="checkbox" name="pendaftaran_dibuka_manual" value="1" @checked(old('pendaftaran_dibuka_manual', $event->pendaftaran_dibuka_manual)) class="h-5 w-5 rounded border-slate-300 text-blue-600">
                    <span>Buka Pendaftaran</span>
                </label>
            </div>

            <div class="pt-3">
                <button type="submit" class="btn-primary w-full sm:w-auto">
                    {{ $event->exists ? 'Simpan Perubahan Event' : 'Terbitkan Event Sekarang' }}
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
