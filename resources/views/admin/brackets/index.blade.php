<x-admin-layout :title="'Bagan & Jadwal — '.$event->judul">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="inline-flex min-h-[44px] items-center text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300">
            ← Kembali ke Kelola Event
        </a>
    </div>

    <div class="card-surface p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Bagan &amp; Jadwal: {{ $event->judul }}</h1>
                <p class="text-base text-slate-600 dark:text-slate-300">
                    Peserta terverifikasi saat ini: <strong>{{ $verifiedCount }}</strong>. Pemenang tiap partai otomatis maju ke babak berikutnya.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.brackets.generate', $event) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <select name="urutan" aria-label="Urutan peserta bagan" class="input-field w-auto">
                    <option value="acak">Acak Otomatis</option>
                    <option value="urut">Urut Waktu Daftar</option>
                </select>
                <button type="submit" class="btn-primary" onclick="return confirm('Membuat bagan baru akan menimpa bagan sebelumnya jika ada. Lanjutkan?')">
                    {{ $matchesByRound->isEmpty() ? 'Buat Bagan Otomatis' : 'Buat Ulang Bagan' }}
                </button>
            </form>
        </div>
    </div>

    @if($matchesByRound->isNotEmpty())
        <div class="mt-6 space-y-6" x-data="{ activeRound: {{ $matchesByRound->keys()->first() }} }">
            <div class="flex flex-wrap gap-2">
                @foreach($matchesByRound as $roundNum => $roundMatches)
                    <button
                        type="button"
                        @click="activeRound = {{ $roundNum }}"
                        :class="activeRound === {{ $roundNum }} ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-300 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700'"
                        class="min-h-[44px] rounded-xl px-4 py-2 text-sm font-semibold"
                    >
                        {{ $roundMatches->first()->nama_babak }}
                    </button>
                @endforeach
            </div>

            @foreach($matchesByRound as $roundNum => $roundMatches)
                <div x-show="activeRound === {{ $roundNum }}" class="grid gap-4 md:grid-cols-2">
                    @foreach($roundMatches as $match)
                        <div class="card-surface p-5">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-sm font-bold text-slate-500 dark:text-slate-400">
                                    {{ $match->nama_babak }} • Partai #{{ $match->urutan }}
                                </span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $match->status === 'selesai' ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $match->status === 'selesai' ? 'Selesai' : 'Menunggu' }}
                                </span>
                            </div>

                            @if($match->is_bye)
                                <p class="rounded-xl bg-slate-50 p-3 text-base dark:bg-slate-800/60">
                                    <strong>{{ $match->registrationA?->nama_tim_atau_peserta ?? '-' }}</strong> lolos otomatis (Bye).
                                </p>
                            @else
                                <form method="POST" action="{{ route('admin.brackets.update-match', [$event, $match]) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label for="jadwal_{{ $match->id }}" class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Jadwal Pertandingan</label>
                                        <input id="jadwal_{{ $match->id }}" name="jadwal" type="datetime-local" value="{{ $match->jadwal?->format('Y-m-d\TH:i') }}" class="input-field min-h-[40px] py-1.5 text-sm">
                                    </div>

                                    <div class="grid grid-cols-12 items-center gap-2">
                                        <div class="col-span-8 truncate rounded-lg bg-slate-50 px-3 py-2 text-sm font-semibold dark:bg-slate-800">
                                            {{ $match->registrationA?->nama_tim_atau_peserta ?? 'Menunggu Pemenang' }}
                                        </div>
                                        <div class="col-span-4">
                                            <input name="skor_a" type="number" min="0" value="{{ $match->skor_a }}" placeholder="Skor" class="input-field min-h-[40px] px-2 text-center text-sm">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-12 items-center gap-2">
                                        <div class="col-span-8 truncate rounded-lg bg-slate-50 px-3 py-2 text-sm font-semibold dark:bg-slate-800">
                                            {{ $match->registrationB?->nama_tim_atau_peserta ?? 'Menunggu Pemenang' }}
                                        </div>
                                        <div class="col-span-4">
                                            <input name="skor_b" type="number" min="0" value="{{ $match->skor_b }}" placeholder="Skor" class="input-field min-h-[40px] px-2 text-center text-sm">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-primary min-h-[42px] w-full text-sm">
                                        Simpan Jadwal &amp; Skor
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif
</x-admin-layout>
