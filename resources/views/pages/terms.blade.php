<x-public-layout title="Syarat dan Ketentuan">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <article class="card-surface space-y-5 p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-slate-900 sm:text-3xl dark:text-white">Syarat &amp; Ketentuan Penayangan</h1>
            <p class="text-base text-slate-700 dark:text-slate-300">
                Untuk menjaga kenyamanan dan keamanan seluruh peserta serta penyelenggara di {{ $siteSettings['platform_name'] }}, aturan berikut berlaku bagi semua pihak:
            </p>

            <ul class="list-disc space-y-3 pl-5 text-base text-slate-700 dark:text-slate-300">
                <li><strong>Dilarang keras</strong> mengajukan atau mempromosikan event yang mengandung unsur perjudian, taruhan ilegal, penipuan, ujaran kebencian, atau konten tidak pantas.</li>
                <li><strong>Wajib kontak aktif:</strong> Penyelenggara harus mencantumkan nomor WhatsApp dan akun media sosial yang aktif serta dapat dihubungi untuk verifikasi sebelum event ditayangkan.</li>
                <li><strong>Transparansi pembayaran:</strong> {{ $siteSettings['platform_name'] }} tidak pernah menampung dana peserta. Penyelenggara bertanggung jawab penuh atas rekening/QRIS yang dicantumkan dan wajib memverifikasi peserta yang sudah membayar.</li>
                <li><strong>Privasi data:</strong> Nomor WhatsApp dan ID game peserta hanya digunakan panitia/admin untuk verifikasi dan koordinasi acara, serta tidak ditampilkan ke publik.</li>
                <li>Admin berhak menolak atau menurunkan event yang melanggar aturan atau mendapat laporan penipuan.</li>
            </ul>

            <div class="pt-2">
                <a href="{{ route('submit-event.create') }}" class="btn-primary">Ajukan Event Sekarang</a>
            </div>
        </article>
    </div>
</x-public-layout>
