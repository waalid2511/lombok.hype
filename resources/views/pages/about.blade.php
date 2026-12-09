<x-public-layout title="Tentang Platform">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <article class="card-surface space-y-5 p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-slate-900 sm:text-3xl dark:text-white">Tentang {{ $siteSettings['platform_name'] }}</h1>
            <p class="text-base text-slate-700 dark:text-slate-300">
                {{ $siteSettings['platform_name'] }} adalah platform web gratis untuk mempublikasikan event komunitas, kampus, turnamen esports, dan kegiatan olahraga di Lombok agar mudah ditemukan dan didaftari siapa saja langsung dari HP.
            </p>

            <div class="rounded-xl bg-slate-50 p-5 dark:bg-slate-800/70">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pembuat Platform</h2>
                <p class="mt-1.5 text-base text-slate-700 dark:text-slate-300">
                    Dibuat oleh <strong class="text-slate-900 dark:text-white">{{ $siteSettings['creator_name'] }}</strong>.
                </p>
                <p class="mt-2 text-base text-slate-600 dark:text-slate-300">
                    {{ $siteSettings['creator_bio'] }}
                </p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ $siteSettings['creator_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-primary">
                        Kunjungi Profil Pembuat
                    </a>
                    <a href="{{ \App\Support\PhoneHelper::waMeUrl($siteSettings['contact_whatsapp'], 'Halo '.$siteSettings['creator_name'].', saya menghubungi dari '.$siteSettings['platform_name']) }}" target="_blank" rel="noopener noreferrer" class="btn-secondary">
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>

            <div class="space-y-2 border-t border-slate-100 pt-5 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Bagaimana Pembayaran Bekerja?</h2>
                <p class="text-base text-slate-700 dark:text-slate-300">
                    {{ $siteSettings['platform_name'] }} tidak menampung uang pendaftaran. Untuk event berbayar, peserta mentransfer langsung ke rekening atau QRIS penyelenggara, lalu mengunggah bukti bayar agar panitia dapat memverifikasi slotnya.
                </p>
            </div>
        </article>
    </div>
</x-public-layout>
