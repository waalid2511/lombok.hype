<x-public-layout :title="'Daftar — '.$event->judul">
    @php
        $isTeam = $event->isTeamEvent();
        $isEsports = $event->kategori === 'Esports';
        $minMembers = $isTeam ? $event->min_anggota : 1;
        $maxMembers = $isTeam ? ($event->max_anggota + $event->max_cadangan) : 1;

        $oldMembers = old('members');
        if (! is_array($oldMembers) || count($oldMembers) === 0) {
            $oldMembers = [];
            if ($isTeam) {
                for ($i = 0; $i < $minMembers; $i++) {
                    $oldMembers[] = [
                        'nama' => '',
                        'id_game' => '',
                        'nickname' => '',
                        'peran' => $i === 0 ? 'ketua' : 'anggota',
                    ];
                }
            } else {
                $oldMembers[] = [
                    'nama' => old('nama_tim_atau_peserta', ''),
                    'id_game' => '',
                    'nickname' => '',
                    'peran' => 'ketua',
                ];
            }
        }
    @endphp

    <div
        class="mx-auto max-w-2xl px-4 py-6 sm:py-8"
        x-data="{
            step: {{ $errors->has('bukti_bayar') || $errors->has('setuju') ? 3 : ($errors->has('members*') ? 2 : 1) }},
            isTeam: {{ $isTeam ? 'true' : 'false' }},
            isEsports: {{ $isEsports ? 'true' : 'false' }},
            isPaid: {{ $event->isPaid() ? 'true' : 'false' }},
            minMembers: {{ $minMembers }},
            maxMembers: {{ $maxMembers }},
            maxMainMembers: {{ $event->max_anggota }},
            teamName: @js(old('nama_tim_atau_peserta', '')),
            leaderName: @js(old('nama_ketua', '')),
            whatsapp: @js(old('whatsapp', '')),
            members: @js(array_values($oldMembers)),
            activePlayerIndex: 0,
            agreed: {{ old('setuju') ? 'true' : 'false' }},
            proofPreview: null,
            proofName: '',
            proofError: '',
            touched: {},
            submitting: false,

            touch(field) {
                this.touched[field] = true;
            },
            isValidWa(val) {
                const cleaned = (val || '').replace(/[\s-]/g, '');
                return /^(\+?62|0)8[0-9]{7,13}$/.test(cleaned);
            },
            step1Valid() {
                if (!this.teamName || this.teamName.trim().length < 2) return false;
                if (this.isTeam && (!this.leaderName || this.leaderName.trim().length < 2)) return false;
                if (!this.isValidWa(this.whatsapp)) return false;
                return true;
            },
            memberValid(m) {
                if (!this.isTeam) {
                    return true;
                }
                if (!m.nama || m.nama.trim().length < 2) return false;
                if (this.isEsports && (!m.id_game || m.id_game.trim().length < 1)) return false;
                return true;
            },
            step2Valid() {
                if (!this.isTeam) {
                    return !this.isEsports || (this.members[0]?.id_game && this.members[0].id_game.trim().length > 0);
                }
                if (this.members.length < this.minMembers || this.members.length > this.maxMembers) return false;
                return this.members.every(m => this.memberValid(m));
            },
            addReservePlayer() {
                if (this.members.length >= this.maxMembers) return;
                const peran = this.members.length >= this.maxMainMembers ? 'cadangan' : 'anggota';
                this.members.push({ nama: '', id_game: '', nickname: '', peran });
                this.activePlayerIndex = this.members.length - 1;
            },
            removePlayer(idx) {
                if (this.members.length <= this.minMembers || idx === 0) return;
                this.members.splice(idx, 1);
                if (this.activePlayerIndex >= this.members.length) {
                    this.activePlayerIndex = this.members.length - 1;
                }
            },
            handleProofChange(event) {
                this.proofError = '';
                const file = event.target.files[0];
                if (!file) {
                    this.proofPreview = null;
                    this.proofName = '';
                    return;
                }
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(file.type)) {
                    this.proofError = 'Format gambar harus JPG, PNG, atau WEBP.';
                    event.target.value = '';
                    this.proofPreview = null;
                    return;
                }
                if (file.size > 3 * 1024 * 1024) {
                    this.proofError = 'Ukuran gambar terlalu besar. Maksimal 3 MB.';
                    event.target.value = '';
                    this.proofPreview = null;
                    return;
                }
                this.proofName = file.name;
                const reader = new FileReader();
                reader.onload = e => { this.proofPreview = e.target.result; };
                reader.readAsDataURL(file);
            },
            goToStep(target) {
                if (target === 2) {
                    this.touched.teamName = true;
                    this.touched.leaderName = true;
                    this.touched.whatsapp = true;
                    if (!this.step1Valid()) return;
                    if (this.isTeam && this.members[0] && !this.members[0].nama) {
                        this.members[0].nama = this.leaderName;
                    }
                }
                if (target === 3) {
                    this.members.forEach((_, idx) => {
                        this.touched['m_nama_' + idx] = true;
                        this.touched['m_game_' + idx] = true;
                    });
                    if (!this.step2Valid()) {
                        const firstInvalid = this.members.findIndex(m => !this.memberValid(m));
                        if (firstInvalid >= 0) this.activePlayerIndex = firstInvalid;
                        return;
                    }
                }
                this.step = target;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }"
    >
        <div class="mb-4">
            <a href="{{ route('events.show', $event) }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Detail Event
            </a>
        </div>

        <div class="card-surface p-5 sm:p-7">
            <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                <p class="text-sm font-semibold text-blue-600 dark:text-blue-400">
                    Langkah <span x-text="step"></span> dari 3
                </p>
                <h1 class="mt-1 text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">
                    Daftar: {{ $event->judul }}
                </h1>
                <div class="mt-3 grid grid-cols-3 gap-2" aria-hidden="true">
                    <div class="h-2 rounded-full transition" :class="step >= 1 ? 'bg-blue-600' : 'bg-slate-200 dark:bg-slate-800'"></div>
                    <div class="h-2 rounded-full transition" :class="step >= 2 ? 'bg-blue-600' : 'bg-slate-200 dark:bg-slate-800'"></div>
                    <div class="h-2 rounded-full transition" :class="step >= 3 ? 'bg-blue-600' : 'bg-slate-200 dark:bg-slate-800'"></div>
                </div>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Sisa kuota: <strong>{{ $remainingSlots }}</strong> {{ $isTeam ? 'tim' : 'slot' }} • Biaya: <strong>{{ $event->formattedFee() }}</strong>
                </p>
            </div>

            @if($errors->any())
                <div role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-base text-rose-900 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200">
                    <p class="font-bold">Ada isian yang perlu diperbaiki:</p>
                    <ul class="mt-1.5 list-disc space-y-1 pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('events.register.store', $event) }}"
                enctype="multipart/form-data"
                @submit="submitting = true"
                class="mt-5"
            >
                @csrf

                {{-- LANGKAH 1: DATA TIM / PESERTA (Maks 3 input) --}}
                <div x-show="step === 1" class="space-y-5">
                    <div>
                        <label for="nama_tim_atau_peserta" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                            {{ $isTeam ? 'Nama Tim' : 'Nama Lengkap Peserta' }} <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="nama_tim_atau_peserta"
                            name="nama_tim_atau_peserta"
                            type="text"
                            x-model="teamName"
                            @blur="touch('teamName')"
                            placeholder="{{ $isTeam ? 'Contoh: Sasak Squad' : 'Contoh: Budi Santoso' }}"
                            class="input-field"
                            required
                        >
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $isTeam ? 'Nama ini akan ditampilkan pada daftar tim & bagan.' : 'Nama ini akan tampil di daftar peserta terverifikasi.' }}
                        </p>
                        <p x-show="touched.teamName && (!teamName || teamName.trim().length < 2)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            {{ $isTeam ? 'Nama tim belum diisi. Contoh: Sasak Squad.' : 'Nama peserta belum diisi. Contoh: Budi Santoso.' }}
                        </p>
                    </div>

                    @if($isTeam)
                        <div>
                            <label for="nama_ketua" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Nama Ketua Tim <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="nama_ketua"
                                name="nama_ketua"
                                type="text"
                                x-model="leaderName"
                                @blur="touch('leaderName')"
                                placeholder="Contoh: Lalu Ahmad"
                                class="input-field"
                                required
                            >
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Penanggung jawab komunikasi dengan panitia.</p>
                            <p x-show="touched.leaderName && (!leaderName || leaderName.trim().length < 2)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                                Nama ketua tim belum diisi. Contoh: Lalu Ahmad.
                            </p>
                        </div>
                    @endif

                    <div>
                        <label for="whatsapp" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                            Nomor WhatsApp {{ $isTeam ? 'Ketua' : '' }} <span class="text-rose-600">*</span>
                        </label>
                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="tel"
                            inputmode="tel"
                            x-model="whatsapp"
                            @blur="touch('whatsapp')"
                            placeholder="Contoh: 081234567890"
                            class="input-field"
                            required
                        >
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Untuk konfirmasi panitia &amp; cek status. Tidak pernah ditampilkan ke publik.
                        </p>
                        <p x-show="touched.whatsapp && !whatsapp" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            Nomor WhatsApp belum diisi. Contoh: 081234567890.
                        </p>
                        <p x-show="touched.whatsapp && whatsapp && !isValidWa(whatsapp)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                            Format WhatsApp kurang tepat. Gunakan awalan 08 atau 628, contoh: 081234567890.
                        </p>
                    </div>

                    <div class="pt-2">
                        <button type="button" @click="goToStep(2)" class="btn-primary w-full">
                            Lanjut ke Langkah 2
                        </button>
                    </div>
                </div>

                {{-- LANGKAH 2: DATA PEMAIN (Maks 3 input terlihat per pemain aktif) --}}
                <div x-show="step === 2" x-cloak class="space-y-5">
                    @if($isTeam)
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Data Pemain ({{ $event->min_anggota }}–{{ $maxMembers }} orang)</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Pilih nomor pemain di bawah untuk mengisi datanya satu per satu. Data tidak akan hilang saat berpindah pemain.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <template x-for="(member, idx) in members" :key="idx">
                                <button
                                    type="button"
                                    @click="activePlayerIndex = idx"
                                    :class="activePlayerIndex === idx
                                        ? 'bg-blue-600 text-white border-blue-600'
                                        : (memberValid(member) ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-200 dark:border-emerald-800' : 'bg-slate-100 text-slate-700 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700')"
                                    class="min-h-[44px] rounded-xl border px-3.5 py-2 text-sm font-semibold transition"
                                >
                                    <span x-text="idx === 0 ? 'Pemain 1 (Ketua)' : (member.peran === 'cadangan' ? 'Cadangan' : 'Pemain ' + (idx + 1))"></span>
                                </button>
                            </template>

                            <template x-if="members.length < maxMembers">
                                <button
                                    type="button"
                                    @click="addReservePlayer()"
                                    class="min-h-[44px] rounded-xl border border-dashed border-blue-400 px-3.5 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50 dark:text-blue-300 dark:hover:bg-blue-950/40"
                                >
                                    + Tambah Pemain
                                </button>
                            </template>
                        </div>

                        <template x-for="(member, idx) in members" :key="idx">
                            <div x-show="activePlayerIndex === idx" class="space-y-4 rounded-xl border border-slate-200 bg-slate-50/60 p-4 dark:border-slate-700 dark:bg-slate-800/40">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="idx === 0 ? 'Pemain 1 (Ketua)' : (member.peran === 'cadangan' ? 'Pemain Cadangan' : 'Pemain ' + (idx + 1))"></h3>
                                    <button
                                        type="button"
                                        x-show="idx >= minMembers"
                                        @click="removePlayer(idx)"
                                        class="text-sm font-semibold text-rose-600 hover:underline"
                                    >
                                        Hapus Pemain
                                    </button>
                                </div>

                                <input type="hidden" :name="'members[' + idx + '][peran]'" x-model="member.peran">

                                <div>
                                    <label :for="'member_nama_' + idx" class="mb-1 block text-sm font-semibold text-slate-800 dark:text-slate-100">
                                        Nama Lengkap <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        :id="'member_nama_' + idx"
                                        :name="'members[' + idx + '][nama]'"
                                        type="text"
                                        x-model="member.nama"
                                        @blur="touch('m_nama_' + idx)"
                                        placeholder="Contoh: Rizky Pratama"
                                        class="input-field"
                                        required
                                    >
                                    <p x-show="touched['m_nama_' + idx] && (!member.nama || member.nama.trim().length < 2)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                                        Nama pemain belum diisi.
                                    </p>
                                </div>

                                <div>
                                    <label :for="'member_id_game_' + idx" class="mb-1 block text-sm font-semibold text-slate-800 dark:text-slate-100">
                                        ID Game @if($isEsports)<span class="text-rose-600">*</span>@else<span class="font-normal text-slate-500">(opsional)</span>@endif
                                    </label>
                                    <input
                                        :id="'member_id_game_' + idx"
                                        :name="'members[' + idx + '][id_game]'"
                                        type="text"
                                        x-model="member.id_game"
                                        @blur="touch('m_game_' + idx)"
                                        placeholder="Contoh: 123456789 (1234)"
                                        class="input-field"
                                        @if($isEsports) required @endif
                                    >
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Satu ID game hanya boleh dipakai satu kali di event ini.</p>
                                    <p x-show="isEsports && touched['m_game_' + idx] && (!member.id_game || member.id_game.trim().length < 1)" x-cloak class="mt-1 text-sm font-medium text-rose-600">
                                        ID Game pemain wajib diisi untuk event Esports.
                                    </p>
                                </div>

                                <div>
                                    <label :for="'member_nickname_' + idx" class="mb-1 block text-sm font-semibold text-slate-800 dark:text-slate-100">
                                        Nickname <span class="font-normal text-slate-500">(opsional)</span>
                                    </label>
                                    <input
                                        :id="'member_nickname_' + idx"
                                        :name="'members[' + idx + '][nickname]'"
                                        type="text"
                                        x-model="member.nickname"
                                        placeholder="Contoh: SasakPro99"
                                        class="input-field"
                                    >
                                </div>

                                <div x-show="idx + 1 < members.length" class="pt-1">
                                    <button type="button" @click="activePlayerIndex = idx + 1" class="btn-secondary w-full text-sm">
                                        Isi Pemain Berikutnya →
                                    </button>
                                </div>
                            </div>
                        </template>
                    @else
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Detail Tambahan Peserta</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Lengkapi jika event memerlukan ID akun atau nama panggilan.
                            </p>
                        </div>

                        <div>
                            <label for="solo_id_game" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                ID Game / Nomor Identitas @if($isEsports)<span class="text-rose-600">*</span>@else<span class="font-normal text-slate-500">(opsional)</span>@endif
                            </label>
                            <input
                                id="solo_id_game"
                                name="members[0][id_game]"
                                type="text"
                                x-model="members[0].id_game"
                                placeholder="Contoh: 123456789 atau kosongkan jika bukan lomba game"
                                class="input-field"
                            >
                        </div>

                        <div>
                            <label for="solo_nickname" class="mb-1 block text-base font-semibold text-slate-800 dark:text-slate-100">
                                Nama Panggilan / Nickname <span class="font-normal text-slate-500">(opsional)</span>
                            </label>
                            <input
                                id="solo_nickname"
                                name="members[0][nickname]"
                                type="text"
                                x-model="members[0].nickname"
                                placeholder="Contoh: BudiLombok"
                                class="input-field"
                            >
                        </div>
                    @endif

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                        <button type="button" @click="goToStep(1)" class="btn-secondary w-full sm:w-1/3">
                            Kembali
                        </button>
                        <button type="button" @click="goToStep(3)" class="btn-primary w-full sm:w-2/3">
                            Lanjut ke Langkah 3
                        </button>
                    </div>
                </div>

                {{-- LANGKAH 3: RINGKASAN & PEMBAYARAN --}}
                <div x-show="step === 3" x-cloak class="space-y-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Tinjau Data &amp; Selesaikan</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pastikan semua data sudah benar sebelum dikirim.</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-base dark:border-slate-700 dark:bg-slate-800/60">
                        <dl class="space-y-2">
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">{{ $isTeam ? 'Nama Tim' : 'Nama Peserta' }}</dt>
                                <dd class="font-bold text-slate-900 dark:text-white" x-text="teamName"></dd>
                            </div>
                            <template x-if="isTeam">
                                <div class="flex justify-between gap-4">
                                    <dt class="text-slate-500 dark:text-slate-400">Ketua Tim</dt>
                                    <dd class="font-semibold text-slate-900 dark:text-white" x-text="leaderName"></dd>
                                </div>
                            </template>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">WhatsApp</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white" x-text="whatsapp"></dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Biaya Daftar</dt>
                                <dd class="font-bold text-blue-700 dark:text-blue-400">{{ $event->formattedFee() }}</dd>
                            </div>
                        </dl>
                    </div>

                    @if($event->isPaid())
                        <div class="space-y-4 rounded-xl border border-blue-200 bg-blue-50/70 p-4 dark:border-blue-900 dark:bg-blue-950/30">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Instruksi Pembayaran Panitia</h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                    Nominal yang harus ditransfer: <strong class="text-base text-slate-900 dark:text-white">{{ $event->formattedFee() }}</strong>
                                </p>
                                @if($event->instruksi_pembayaran)
                                    <div class="mt-2 whitespace-pre-line rounded-lg bg-white p-3 text-base font-medium text-slate-800 dark:bg-slate-900 dark:text-slate-100">{{ $event->instruksi_pembayaran }}</div>
                                @endif
                                @if($event->qrisUrl())
                                    <div class="mt-3">
                                        <p class="mb-1.5 text-sm font-semibold text-slate-700 dark:text-slate-200">Scan QRIS Panitia:</p>
                                        <img src="{{ $event->qrisUrl() }}" alt="QRIS Pembayaran {{ $event->judul }}" class="max-h-64 rounded-xl border border-slate-200 bg-white p-2">
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label for="bukti_bayar" class="mb-1 block text-base font-semibold text-slate-900 dark:text-white">
                                    Unggah Bukti Pembayaran <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    id="bukti_bayar"
                                    name="bukti_bayar"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    @change="handleProofChange($event)"
                                    class="block w-full rounded-xl border border-slate-300 bg-white p-2.5 text-sm text-slate-700 file:mr-3 file:min-h-[38px] file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:font-semibold file:text-blue-700 hover:file:bg-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:file:bg-blue-900/50 dark:file:text-blue-200"
                                    required
                                >
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    Format JPG, PNG, atau WEBP. Ukuran maksimal 3 MB. Pembayaran langsung ke penyelenggara.
                                </p>
                                <p x-show="proofError" x-cloak class="mt-1 text-sm font-medium text-rose-600" x-text="proofError"></p>

                                <div x-show="proofPreview" x-cloak class="mt-3">
                                    <p class="mb-1 text-sm font-semibold text-emerald-700 dark:text-emerald-300">Pratinjau Bukti Bayar:</p>
                                    <img :src="proofPreview" alt="Pratinjau bukti pembayaran" class="max-h-56 rounded-xl border border-slate-200 object-contain">
                                </div>
                            </div>
                        </div>
                    @endif

                    <label for="setuju" class="flex min-h-[44px] cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3.5 dark:border-slate-700">
                        <input
                            id="setuju"
                            name="setuju"
                            type="checkbox"
                            value="1"
                            x-model="agreed"
                            class="mt-0.5 h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-600"
                            required
                        >
                        <span class="text-base text-slate-700 dark:text-slate-200">
                            Saya menyatakan data di atas benar dan siap mengikuti aturan event yang ditetapkan panitia.
                        </span>
                    </label>

                    <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row">
                        <button type="button" @click="goToStep(2)" :disabled="submitting" class="btn-secondary w-full sm:w-1/3">
                            Kembali
                        </button>
                        <button
                            type="submit"
                            :disabled="submitting || !agreed"
                            class="btn-primary w-full sm:w-2/3"
                        >
                            <svg x-show="submitting" x-cloak class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-show="!submitting">{{ $isTeam ? 'Daftarkan Tim' : 'Kirim Pendaftaran' }}</span>
                            <span x-show="submitting" x-cloak>Sedang Mengirim...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-public-layout>
