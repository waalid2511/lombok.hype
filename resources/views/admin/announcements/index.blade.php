<x-admin-layout :title="'Pengumuman — '.$event->judul">
    <div class="mb-4">
        <a href="{{ route('admin.events.index') }}" class="inline-flex min-h-[44px] items-center text-base font-medium text-slate-600 hover:text-blue-600 dark:text-slate-300">
            ← Kembali ke Kelola Event
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="card-surface p-5 lg:col-span-5">
            <h1 class="text-xl font-extrabold text-slate-900 dark:text-white">Tambah Pengumuman</h1>
            <p class="text-sm text-slate-500">{{ $event->judul }}</p>

            <form method="POST" action="{{ route('admin.announcements.store', $event) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="judul" class="mb-1 block text-sm font-semibold">Judul Pengumuman *</label>
                    <input id="judul" name="judul" type="text" placeholder="Contoh: Jadwal Check-in Diubah ke 09.00 WITA" class="input-field" required>
                </div>
                <div>
                    <label for="isi" class="mb-1 block text-sm font-semibold">Isi Pesan *</label>
                    <textarea id="isi" name="isi" rows="4" placeholder="Tulis info lengkap untuk peserta..." class="input-field min-h-[110px]" required></textarea>
                </div>
                <label class="inline-flex min-h-[44px] items-center gap-2">
                    <input type="checkbox" name="is_pinned" value="1" class="h-5 w-5 rounded border-slate-300 text-blue-600">
                    <span>Sematkan di paling atas</span>
                </label>
                <button type="submit" class="btn-primary w-full">Terbitkan Pengumuman</button>
            </form>
        </div>

        <div class="space-y-3 lg:col-span-7">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengumuman Aktif</h2>
            @forelse($announcements as $item)
                <article class="card-surface flex items-start justify-between gap-4 p-5">
                    <div>
                        <div class="flex items-center gap-2">
                            @if($item->is_pinned)
                                <span class="rounded bg-blue-50 px-2 py-0.5 text-xs font-bold text-blue-700">Disematkan</span>
                            @endif
                            <span class="text-xs text-slate-500">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <h3 class="mt-1 font-bold text-slate-900 dark:text-white">{{ $item->judul }}</h3>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $item->isi }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.announcements.destroy', [$event, $item]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-secondary min-h-[40px] px-3 text-sm text-rose-700" onclick="return confirm('Hapus pengumuman ini?')">
                            Hapus
                        </button>
                    </form>
                </article>
            @empty
                <div class="card-surface p-6 text-slate-500">Belum ada pengumuman untuk event ini.</div>
            @endforelse
        </div>
    </div>
</x-admin-layout>
