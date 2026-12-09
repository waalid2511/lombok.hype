<x-public-layout title="Ajukan Event Gratis">
    <div
        class="mx-auto max-w-2xl px-4 py-6 sm:py-8"
        x-data="{
            step: {{ $errors->hasAny(['judul','kategori','deskripsi','tanggal_mulai','tanggal_selesai','tenggat_pendaftaran','lokasi','kuota','poster','qris']) ? 2 : ($errors->has('setuju') ? 3 : 1) }},
            subStep: 1,
            orgName: @js(old('organizer_nama', '')),
            orgWa: @js(old('organizer_whatsapp', '')),
            orgEmail: @js(old('organizer_email', '')),
            orgIg: @js(old('organizer_instagram', '')),
            judul: @js(old('judul', '')),
            kategori: @js(old('kategori', 'Esports')),
            deskripsi: @js(old('deskripsi', '')),
            aturan: @js(old('aturan', '')),
            hadiah: @js(old('hadiah', '')),
            tanggalMulai: @js(old('tanggal_mulai', '')),
            tanggalSelesai: @js(old('tanggal_selesai', '')),
            tenggat: @js(old('tenggat_pendaftaran', '')),
            isOnline: {{ old('is_online') ? 'true' : 'false' }},
            lokasi: @js(old('lokasi', '')),
            tautanOnline: @js(old('tautan_online', '')),
            kontakPanitia: @js(old('kontak_panitia', '')),
            tipe: @js(old('tipe_pendaftaran', 'tim')),
            minAnggota: {{ (int) old('min_anggota', 5) }},
            maxAnggota: {{ (int) old('max_anggota', 5) }},
            maxCadangan: {{ (int) old('max_cadangan', 1) }},
            kuota: {{ (int) old('kuota', 16) }},
            biaya: {{ (int) old('biaya', 0) }},
            instruksiBayar: @js(old('instruksi_pembayaran', '')),
            pakaiBagan: {{ old('pakai_bagan') ? 'true' : 'false' }},
            agreed: {{ old('setuju') ? 'true' : 'false' }},
            posterPreview: null,
            posterError: '',
            touched: {},
            submitting: false,

            touch(f) { this.touched[f] = true; },
            isValidWa(v) {
                return /^(\+?62|0)8[0-9]{7,13}$/.test((v || '').replace(/[\s-]/g, ''));
            },
            isValidEmail(v) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v || '').trim());
            },
            step1Valid() {
                return this.orgName.trim().length >= 2
                    && this.isValidWa(this.orgWa)
                    && this.isValidEmail(this.orgEmail)
                    && this.orgIg.trim().length >= 3;
            },
            handlePosterChange(e) {
                this.posterError = '';
                const f = e.target.files[0];
                if (!f) { this.posterPreview = null; return; }
                if (!['image/jpeg','image/png','image/webp'].includes(f.type)) {
                    this.posterError = 'Poster harus JPG, PNG, atau WEBP.';
                    e.target.value = '';
                    this.posterPreview = null;
                    return;
                }
                if (f.size > 3 * 1024 * 1024) {
                    this.posterError = 'Ukuran poster maksimal 3 MB.';
                    e.target.value = '';
                    this.posterPreview = null;
                    return;
                }
                const r = new FileReader();
                r.onload = ev => { this.posterPreview = ev.target.result; };
                r.readAsDataURL(f);
            },
            nextFromStep1() {
                ['orgName','orgWa','orgEmail','orgIg'].forEach(f => this.touch(f));
                if (!this.step1Valid()) return;
                this.step = 2;
                this.subStep = 1;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            nextSubStep(target) {
                if (target === 2) {
                    ['judul','deskripsi'].forEach(f => this.touch(f));
                    if (this.judul.trim().length < 4 || this.deskripsi.trim().length < 15) return;
                }
                if (target === 3) {
                    ['tanggalMulai','tanggalSelesai','tenggat','lokasi'].forEach(f => this.touch(f));
                    if (!this.tanggalMulai || !this.tanggalSelesai || !this.tenggat) return;
                    if (!this.isOnline && this.lokasi.trim().length < 2) return;
                }
                this.subStep = target;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            goToStep3() {
                this.touch('kuota');
                if (!this.kuota || this.kuota < 2) return;
                this.step = 3;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }"
    >
        <div class="card-surface p-5 sm:p-7">
            <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                <p class="text-sm font-semibold text-blue-600 dark:text-blue-400">
                    Langkah <span x-text="step"></span> dari 3
                </p>
                <h1 class="mt-1 text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">
                    Ajukan Event Gratis di {{ $siteSettings['platform_name'] }}
                </h1>
                <div class="mt-3 grid grid-cols-3 gap-2" aria-hidden="true">
                    <div class="h-2 rounded-full transition" :class="step >= 1 ? 'bg-blue-600' : 'bg-slate-200 dark:bg-slate-800'"></div>
                    <div class="h-2 rounded-full transition" :class="step >= 2 ? 'bg-blue-600' : 'bg-slate-200 dark:bg-slate-800'"></div>
                    <div class="h-2 rounded-full transition" :class="step >= 3 ? 'bg-blue-600' : 'bg-slate-200 dark:bg-slate-800'"></div>
                </div>
            </div>

            @if($errors->any())
                <div role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-900 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200">
                    <p class="font-bold">Periksa kembali isian Anda:</p>
                    <ul class="mt-1 list-disc space-y-1 pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('submit-event.store') }}"
                enctype="multipart/form-data"
                @submit="submitting = true"
                class="mt-5"
            >
                @csrf

                {{-- LANGKAH 1: PENYELENGGARA (4 isian) --}}
                <div x-show="step === 1" class="space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Data Penyelenggara</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Digunakan oleh admin untuk memverifikasi event Anda sebelum tayang.</p>

                    <div>
                        <label for="organizer_nama" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                            Nama Penyelenggara / Komunitas <span class="text-rose-600">*</span>
                        </label>
                        <input id="organizer_nama" name="organizer_nama" type="text" x-model="orgName" @blur="touch('orgName')" placeholder="Contoh: UKM Esports Unram" class="input-field" required>
                        <p x-show="touched.orgName && orgName.trim().length < 2" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            Nama penyelenggara belum diisi. Contoh: UKM Esports Unram.
                        </p>
                    </div>

                    <div>
                        <label for="organizer_whatsapp" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                            Nomor WhatsApp Aktif <span class="text-rose-600">*</span>
                        </label>
                        <input id="organizer_whatsapp" name="organizer_whatsapp" type="tel" inputmode="tel" x-model="orgWa" @blur="touch('orgWa')" placeholder="Contoh: 081234567890" class="input-field" required>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Admin akan menghubungi nomor ini. Tidak ditampilkan ke publik.</p>
                        <p x-show="touched.orgWa && !isValidWa(orgWa)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            Masukkan nomor WhatsApp yang valid, contoh: 081234567890.
                        </p>
                    </div>

                    <div>
                        <label for="organizer_email" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                            Email Penyelenggara <span class="text-rose-600">*</span>
                        </label>
                        <input id="organizer_email" name="organizer_email" type="email" x-model="orgEmail" @blur="touch('orgEmail')" placeholder="Contoh: panitia@komunitas.id" class="input-field" required>
                        <p x-show="touched.orgEmail && !isValidEmail(orgEmail)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            Masukkan alamat email yang benar, contoh: panitia@komunitas.id.
                        </p>
                    </div>

                    <div>
                        <label for="organizer_instagram" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                            Tautan / Akun Instagram (Verifikasi) <span class="text-rose-600">*</span>
                        </label>
                        <input id="organizer_instagram" name="organizer_instagram" type="text" x-model="orgIg" @blur="touch('orgIg')" placeholder="Contoh: https://instagram.com/mlbbmataram atau @mlbbmataram" class="input-field" required>
                        <p x-show="touched.orgIg && orgIg.trim().length < 3" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            Isi akun Instagram komunitas untuk verifikasi.
                        </p>
                    </div>

                    <div class="pt-2">
                        <button type="button" @click="nextFromStep1()" class="btn-primary w-full">
                            Lanjut ke Langkah 2
                        </button>
                    </div>
                </div>

                {{-- LANGKAH 2: DETAIL EVENT (Dibagi 3 layar ringkas agar maks 4 isian per layar HP) --}}
                <div x-show="step === 2" x-cloak class="space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Detail Event</h2>
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-sm font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            Bagian <span x-text="subStep"></span>/3
                        </span>
                    </div>

                    {{-- Sub-layar 2.1: Informasi Utama (4 isian) --}}
                    <div x-show="subStep === 1" class="space-y-4">
                        <div>
                            <label for="judul" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Nama Event <span class="text-rose-600">*</span>
                            </label>
                            <input id="judul" name="judul" type="text" x-model="judul" @blur="touch('judul')" placeholder="Contoh: Turnamen Futsal Pelajar Mataram" class="input-field" required>
                            <p x-show="touched.judul && judul.trim().length < 4" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                                Nama event minimal 4 huruf. Contoh: Turnamen Futsal Pelajar.
                            </p>
                        </div>

                        <div>
                            <label for="kategori" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Kategori <span class="text-rose-600">*</span>
                            </label>
                            <select id="kategori" name="kategori" x-model="kategori" class="input-field">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="deskripsi" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Deskripsi Event <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="deskripsi" name="deskripsi" rows="4" x-model="deskripsi" @blur="touch('deskripsi')" placeholder="Jelaskan format acara, siapa saja yang boleh ikut, dan info penting lainnya." class="input-field min-h-[110px]" required></textarea>
                            <p x-show="touched.deskripsi && deskripsi.trim().length < 15" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                                Tulis deskripsi singkat minimal 15 karakter agar peserta paham acaranya.
                            </p>
                        </div>

                        <div>
                            <label for="aturan" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Aturan &amp; Hadiah <span class="font-normal text-slate-500">(opsional)</span>
                            </label>
                            <textarea id="aturan" name="aturan" rows="2" x-model="aturan" placeholder="Contoh: 1. Wajib hadir 15 menit sebelum mulai. 2. Hadiah total Rp 2.000.000." class="input-field min-h-[80px]"></textarea>
                            <input type="hidden" name="hadiah" :value="hadiah">
                        </div>

                        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                            <button type="button" @click="step = 1" class="btn-secondary w-full sm:w-1/3">Kembali</button>
                            <button type="button" @click="nextSubStep(2)" class="btn-primary w-full sm:w-2/3">Lanjut ke Jadwal &amp; Lokasi</button>
                        </div>
                    </div>

                    {{-- Sub-layar 2.2: Jadwal & Lokasi (4 isian) --}}
                    <div x-show="subStep === 2" x-cloak class="space-y-4">
                        <div>
                            <label for="tanggal_mulai" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Tanggal &amp; Jam Mulai <span class="text-rose-600">*</span>
                            </label>
                            <input id="tanggal_mulai" name="tanggal_mulai" type="datetime-local" x-model="tanggalMulai" @blur="touch('tanggalMulai')" class="input-field" required>
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Tanggal &amp; Jam Selesai <span class="text-rose-600">*</span>
                            </label>
                            <input id="tanggal_selesai" name="tanggal_selesai" type="datetime-local" x-model="tanggalSelesai" @blur="touch('tanggalSelesai')" class="input-field" required>
                        </div>

                        <div>
                            <label for="tenggat_pendaftaran" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Tenggat Pendaftaran <span class="text-rose-600">*</span>
                            </label>
                            <input id="tenggat_pendaftaran" name="tenggat_pendaftaran" type="datetime-local" x-model="tenggat" @blur="touch('tenggat')" class="input-field" required>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Batas waktu terakhir peserta dapat mendaftar.</p>
                        </div>

                        <div class="space-y-2 rounded-xl border border-slate-200 p-3.5 dark:border-slate-700">
                            <label for="is_online" class="flex min-h-[44px] cursor-pointer items-center gap-3">
                                <input id="is_online" name="is_online" type="checkbox" value="1" x-model="isOnline" class="h-5 w-5 rounded border-slate-300 text-blue-600">
                                <span class="text-base font-semibold text-slate-800 dark:text-slate-100">Event ini dilaksanakan secara Online</span>
                            </label>

                            <div x-show="!isOnline">
                                <label for="lokasi" class="mb-1 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    Alamat / Lokasi Acara <span class="text-rose-600">*</span>
                                </label>
                                <input id="lokasi" name="lokasi" type="text" x-model="lokasi" placeholder="Contoh: Taman Sangkareang, Mataram" class="input-field">
                            </div>

                            <div x-show="isOnline" x-cloak>
                                <label for="tautan_online" class="mb-1 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    Tautan Online / Discord / Zoom <span class="font-normal text-slate-500">(opsional)</span>
                                </label>
                                <input id="tautan_online" name="tautan_online" type="text" x-model="tautanOnline" placeholder="Contoh: https://discord.gg/namaserver" class="input-field">
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                            <button type="button" @click="subStep = 1" class="btn-secondary w-full sm:w-1/3">Kembali</button>
                            <button type="button" @click="nextSubStep(3)" class="btn-primary w-full sm:w-2/3">Lanjut ke Kuota &amp; Poster</button>
                        </div>
                    </div>

                    {{-- Sub-layar 2.3: Tipe, Kuota, Biaya & Poster --}}
                    <div x-show="subStep === 3" x-cloak class="space-y-4">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="tipe_pendaftaran" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                    Tipe Pendaftaran <span class="text-rose-600">*</span>
                                </label>
                                <select id="tipe_pendaftaran" name="tipe_pendaftaran" x-model="tipe" class="input-field">
                                    <option value="tim">Tim / Beregu</option>
                                    <option value="perorangan">Perorangan</option>
                                </select>
                            </div>
                            <div>
                                <label for="kuota" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                    Kuota Maksimal <span class="text-rose-600">*</span>
                                </label>
                                <input id="kuota" name="kuota" type="number" min="2" max="5000" x-model.number="kuota" class="input-field" required>
                            </div>
                        </div>

                        <div x-show="tipe === 'tim'" class="grid grid-cols-3 gap-2 rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                            <div>
                                <label for="min_anggota" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">Min Inti</label>
                                <input id="min_anggota" name="min_anggota" type="number" min="1" max="20" x-model.number="minAnggota" class="input-field px-2 text-center">
                            </div>
                            <div>
                                <label for="max_anggota" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">Maks Inti</label>
                                <input id="max_anggota" name="max_anggota" type="number" min="1" max="20" x-model.number="maxAnggota" class="input-field px-2 text-center">
                            </div>
                            <div>
                                <label for="max_cadangan" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-200">Cadangan</label>
                                <input id="max_cadangan" name="max_cadangan" type="number" min="0" max="5" x-model.number="maxCadangan" class="input-field px-2 text-center">
                            </div>
                        </div>

                        <div>
                            <label for="biaya" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Biaya Pendaftaran (Rupiah)
                            </label>
                            <input id="biaya" name="biaya" type="number" min="0" step="1000" x-model.number="biaya" placeholder="0 jika gratis" class="input-field">
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Isi <strong>0</strong> jika event ini gratis.</p>
                        </div>

                        <div x-show="biaya > 0" x-cloak class="space-y-3 rounded-xl border border-blue-200 bg-blue-50/50 p-4 dark:border-blue-900 dark:bg-blue-950/30">
                            <div>
                                <label for="instruksi_pembayaran" class="mb-1 block text-sm font-semibold text-slate-800 dark:text-slate-100">
                                    Rekening / Instruksi Pembayaran
                                </label>
                                <textarea id="instruksi_pembayaran" name="instruksi_pembayaran" rows="2" x-model="instruksiBayar" placeholder="Contoh: Transfer BCA 1234567890 a.n. Nama Panitia" class="input-field min-h-[80px]"></textarea>
                            </div>
                            <div>
                                <label for="qris" class="mb-1 block text-sm font-semibold text-slate-800 dark:text-slate-100">
                                    Gambar QRIS <span class="font-normal text-slate-500">(opsional, maks 3 MB)</span>
                                </label>
                                <input id="qris" name="qris" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                            </div>
                        </div>

                        <div>
                            <label for="poster" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Poster Event <span class="font-normal text-slate-500">(opsional, JPG/PNG/WEBP maks 3 MB)</span>
                            </label>
                            <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" @change="handlePosterChange($event)" class="block w-full rounded-xl border border-slate-300 bg-white p-2 text-sm dark:border-slate-700 dark:bg-slate-900">
                            <p x-show="posterError" x-cloak class="mt-1 text-sm font-medium text-rose-600" x-text="posterError"></p>
                            <img x-show="posterPreview" x-cloak :src="posterPreview" alt="Pratinjau poster event" class="mt-2 max-h-44 rounded-xl border border-slate-200 object-cover">
                        </div>

                        <label for="pakai_bagan" class="flex min-h-[44px] cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 dark:border-slate-700">
                            <input id="pakai_bagan" name="pakai_bagan" type="checkbox" value="1" x-model="pakaiBagan" class="h-5 w-5 rounded border-slate-300 text-blue-600">
                            <span class="text-base text-slate-800 dark:text-slate-100">Aktifkan bagan &amp; jadwal sistem gugur</span>
                        </label>

                        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                            <button type="button" @click="subStep = 2" class="btn-secondary w-full sm:w-1/3">Kembali</button>
                            <button type="button" @click="goToStep3()" class="btn-primary w-full sm:w-2/3">Lanjut ke Langkah 3</button>
                        </div>
                    </div>
                </div>

                {{-- LANGKAH 3: TINJAU & KIRIM --}}
                <div x-show="step === 3" x-cloak class="space-y-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Tinjau Pengajuan Event</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Event akan ditinjau terlebih dahulu oleh admin sebelum tampil di publik.</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-base dark:border-slate-700 dark:bg-slate-800/60">
                        <dl class="space-y-2">
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Penyelenggara</dt>
                                <dd class="text-right font-semibold text-slate-900 dark:text-white" x-text="orgName"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">WhatsApp</dt>
                                <dd class="text-right font-semibold text-slate-900 dark:text-white" x-text="orgWa"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Nama Event</dt>
                                <dd class="text-right font-bold text-slate-900 dark:text-white" x-text="judul"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Kategori</dt>
                                <dd class="text-right font-semibold text-slate-900 dark:text-white" x-text="kategori"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Lokasi</dt>
                                <dd class="text-right font-semibold text-slate-900 dark:text-white" x-text="isOnline ? 'Online' : lokasi"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Kuota &amp; Biaya</dt>
                                <dd class="text-right font-semibold text-slate-900 dark:text-white" x-text="kuota + ' slot • ' + (biaya > 0 ? 'Rp ' + Number(biaya).toLocaleString('id-ID') : 'Gratis')"></dd>
                            </div>
                        </dl>
                    </div>

                    <label for="setuju_syarat" class="flex min-h-[44px] cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 dark:border-slate-700">
                        <input id="setuju_syarat" name="setuju" type="checkbox" value="1" x-model="agreed" class="mt-0.5 h-5 w-5 rounded border-slate-300 text-blue-600" required>
                        <span class="text-base text-slate-700 dark:text-slate-200">
                            Saya menyetujui <a href="{{ route('terms') }}" target="_blank" class="font-semibold text-blue-600 underline">Syarat &amp; Ketentuan</a> dan menjamin event ini bebas dari perjudian maupun penipuan.
                        </span>
                    </label>

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                        <button type="button" @click="step = 2; subStep = 3" :disabled="submitting" class="btn-secondary w-full sm:w-1/3">
                            Kembali
                        </button>
                        <button type="submit" :disabled="submitting || !agreed" class="btn-primary w-full sm:w-2/3">
                            <span x-show="!submitting">Kirim Pengajuan Event</span>
                            <span x-show="submitting" x-cloak>Sedang Mengirim...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-public-layout>
