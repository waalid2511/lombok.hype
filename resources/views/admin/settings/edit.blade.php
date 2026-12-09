<x-admin-layout title="Pengaturan Platform & Pembuat">
    <div class="card-surface max-w-2xl p-5 sm:p-7">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Pengaturan Platform &amp; Profil Pembuat</h1>
        <p class="mt-1 text-base text-slate-600 dark:text-slate-300">
            Nama pembuat dan tautan di bawah akan tampil di footer semua halaman, halaman detail event, dan halaman Tentang.
        </p>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="platform_name" class="mb-1 block text-sm font-semibold">Nama Platform</label>
                <input id="platform_name" name="platform_name" type="text" value="{{ old('platform_name', $settings['platform_name'] ?? 'LombokHype') }}" class="input-field" required>
            </div>

            <div>
                <label for="creator_name" class="mb-1 block text-sm font-semibold">Nama / Identitas Pembuat</label>
                <input id="creator_name" name="creator_name" type="text" value="{{ old('creator_name', $settings['creator_name'] ?? 'walidthohir@gamil.com') }}" class="input-field" required>
            </div>

            <div>
                <label for="creator_url" class="mb-1 block text-sm font-semibold">Tautan Profil / Email Pembuat (https:// atau mailto:)</label>
                <input id="creator_url" name="creator_url" type="text" value="{{ old('creator_url', $settings['creator_url'] ?? 'mailto:walidthohir@gamil.com') }}" class="input-field" required>
            </div>

            <div>
                <label for="creator_bio" class="mb-1 block text-sm font-semibold">Deskripsi Singkat Pembuat / Platform</label>
                <textarea id="creator_bio" name="creator_bio" rows="3" class="input-field min-h-[90px]" required>{{ old('creator_bio', $settings['creator_bio'] ?? '') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact_whatsapp" class="mb-1 block text-sm font-semibold">WhatsApp Kontak Platform</label>
                    <input id="contact_whatsapp" name="contact_whatsapp" type="text" value="{{ old('contact_whatsapp', $settings['contact_whatsapp'] ?? '081234567890') }}" class="input-field" required>
                </div>
                <div>
                    <label for="contact_email" class="mb-1 block text-sm font-semibold">Email Kontak</label>
                    <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $settings['contact_email'] ?? 'halo@lombokhype.id') }}" class="input-field" required>
                </div>
            </div>

            <div>
                <label for="verification_hold_hours" class="mb-1 block text-sm font-semibold">Batas Waktu Tahan Kuota Menunggu Verifikasi (Jam)</label>
                <input id="verification_hold_hours" name="verification_hold_hours" type="number" min="1" max="168" value="{{ old('verification_hold_hours', $settings['verification_hold_hours'] ?? 24) }}" class="input-field" required>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</x-admin-layout>
