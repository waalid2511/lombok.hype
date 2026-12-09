<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventSubmissionRequest;
use App\Models\Event;
use App\Models\Organizer;
use App\Services\MediaUploadService;
use App\Support\PhoneHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventSubmissionController extends Controller
{
    public function create(): View
    {
        return view('submit-event.create', [
            'categories' => Event::CATEGORIES,
        ]);
    }

    public function store(StoreEventSubmissionRequest $request, MediaUploadService $mediaService): RedirectResponse
    {
        $data = $request->validated();

        $organizer = Organizer::create([
            'nama' => trim($data['organizer_nama']),
            'whatsapp' => PhoneHelper::normalize($data['organizer_whatsapp']),
            'email' => trim($data['organizer_email']),
            'instagram_url' => trim($data['organizer_instagram']),
        ]);

        $posterPath = $request->hasFile('poster')
            ? $mediaService->storePublicImage($request->file('poster'), 'posters')
            : null;

        $qrisPath = $request->hasFile('qris')
            ? $mediaService->storePublicImage($request->file('qris'), 'qris')
            : null;

        $isTeam = $data['tipe_pendaftaran'] === Event::TYPE_TEAM;
        $minAnggota = $isTeam ? max(1, (int) ($data['min_anggota'] ?? 5)) : 1;
        $maxAnggota = $isTeam ? max($minAnggota, (int) ($data['max_anggota'] ?? $minAnggota)) : 1;
        $maxCadangan = $isTeam ? max(0, (int) ($data['max_cadangan'] ?? 1)) : 0;

        $isOnline = (bool) ($data['is_online'] ?? false);

        Event::create([
            'organizer_id' => $organizer->id,
            'slug' => Event::generateUniqueSlug($data['judul']),
            'judul' => trim($data['judul']),
            'kategori' => $data['kategori'],
            'deskripsi' => trim($data['deskripsi']),
            'aturan' => isset($data['aturan']) ? trim($data['aturan']) : null,
            'hadiah' => isset($data['hadiah']) ? trim($data['hadiah']) : null,
            'poster_path' => $posterPath,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'tenggat_pendaftaran' => $data['tenggat_pendaftaran'],
            'lokasi' => $isOnline ? null : trim((string) ($data['lokasi'] ?? '')),
            'is_online' => $isOnline,
            'tautan_online' => $isOnline ? trim((string) ($data['tautan_online'] ?? '')) : null,
            'kontak_panitia' => isset($data['kontak_panitia']) ? trim($data['kontak_panitia']) : null,
            'tipe_pendaftaran' => $data['tipe_pendaftaran'],
            'min_anggota' => $minAnggota,
            'max_anggota' => $maxAnggota,
            'max_cadangan' => $maxCadangan,
            'kuota' => (int) $data['kuota'],
            'biaya' => (int) ($data['biaya'] ?? 0),
            'instruksi_pembayaran' => isset($data['instruksi_pembayaran']) ? trim($data['instruksi_pembayaran']) : null,
            'qris_path' => $qrisPath,
            'pakai_bagan' => (bool) ($data['pakai_bagan'] ?? false),
            'status_pengajuan' => Event::APPROVAL_PENDING,
            'pendaftaran_dibuka_manual' => true,
        ]);

        return redirect()->route('submit-event.submitted');
    }

    public function submitted(): View
    {
        return view('submit-event.submitted');
    }
}
