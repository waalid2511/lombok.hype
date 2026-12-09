<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organizer;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->with('organizer')
            ->withCount([
                'registrations as verified_count' => fn ($q) => $q->where('status', 'terverifikasi'),
                'registrations as pending_count' => fn ($q) => $q->where('status', 'menunggu_verifikasi'),
            ])
            ->latest()
            ->get();

        return view('admin.events.index', [
            'events' => $events,
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event([
                'kategori' => 'Esports',
                'tipe_pendaftaran' => Event::TYPE_TEAM,
                'min_anggota' => 5,
                'max_anggota' => 5,
                'max_cadangan' => 1,
                'kuota' => 16,
                'biaya' => 0,
                'pendaftaran_dibuka_manual' => true,
                'pakai_bagan' => false,
            ]),
            'categories' => Event::CATEGORIES,
            'organizers' => Organizer::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, MediaUploadService $mediaService): RedirectResponse
    {
        $data = $this->validateEvent($request);

        $posterPath = $request->hasFile('poster')
            ? $mediaService->storePublicImage($request->file('poster'), 'posters')
            : null;
        $qrisPath = $request->hasFile('qris')
            ? $mediaService->storePublicImage($request->file('qris'), 'qris')
            : null;

        $event = Event::create($this->buildPayload($request, $data, $posterPath, $qrisPath, null));

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Event \"{$event->judul}\" berhasil dibuat.");
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'categories' => Event::CATEGORIES,
            'organizers' => Organizer::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Event $event, MediaUploadService $mediaService): RedirectResponse
    {
        $data = $this->validateEvent($request);

        $posterPath = $request->hasFile('poster')
            ? $mediaService->storePublicImage($request->file('poster'), 'posters')
            : $event->poster_path;
        $qrisPath = $request->hasFile('qris')
            ? $mediaService->storePublicImage($request->file('qris'), 'qris')
            : $event->qris_path;

        $event->update($this->buildPayload($request, $data, $posterPath, $qrisPath, $event->id));

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Perubahan pada event \"{$event->judul}\" disimpan.");
    }

    public function toggleRegistration(Event $event): RedirectResponse
    {
        $event->update([
            'pendaftaran_dibuka_manual' => ! $event->pendaftaran_dibuka_manual,
        ]);

        $state = $event->pendaftaran_dibuka_manual ? 'dibuka kembali' : 'ditutup sementara';

        return back()->with('success', "Pendaftaran untuk \"{$event->judul}\" telah {$state}.");
    }

    public function destroy(Event $event): RedirectResponse
    {
        $title = $event->judul;
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Event \"{$title}\" telah dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'organizer_id' => ['nullable', 'exists:organizers,id'],
            'judul' => ['required', 'string', 'min:4', 'max:150'],
            'kategori' => ['required', Rule::in(Event::CATEGORIES)],
            'deskripsi' => ['required', 'string', 'min:10'],
            'aturan' => ['nullable', 'string'],
            'hadiah' => ['nullable', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'tenggat_pendaftaran' => ['required', 'date'],
            'is_online' => ['nullable', 'boolean'],
            'lokasi' => ['nullable', 'string', 'max:200'],
            'tautan_online' => ['nullable', 'string', 'max:255'],
            'kontak_panitia' => ['nullable', 'string', 'max:200'],
            'tipe_pendaftaran' => ['required', Rule::in([Event::TYPE_TEAM, Event::TYPE_INDIVIDUAL])],
            'min_anggota' => ['nullable', 'integer', 'min:1', 'max:20'],
            'max_anggota' => ['nullable', 'integer', 'min:1', 'max:20'],
            'max_cadangan' => ['nullable', 'integer', 'min:0', 'max:5'],
            'kuota' => ['required', 'integer', 'min:1', 'max:5000'],
            'biaya' => ['nullable', 'integer', 'min:0'],
            'instruksi_pembayaran' => ['nullable', 'string'],
            'pakai_bagan' => ['nullable', 'boolean'],
            'pendaftaran_dibuka_manual' => ['nullable', 'boolean'],
            'status_pengajuan' => ['nullable', Rule::in([Event::APPROVAL_PENDING, Event::APPROVAL_APPROVED, Event::APPROVAL_REJECTED])],
            'poster' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'qris' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function buildPayload(Request $request, array $data, ?string $posterPath, ?string $qrisPath, ?int $ignoreId): array
    {
        $isTeam = $data['tipe_pendaftaran'] === Event::TYPE_TEAM;
        $minAnggota = $isTeam ? max(1, (int) ($data['min_anggota'] ?? 5)) : 1;
        $maxAnggota = $isTeam ? max($minAnggota, (int) ($data['max_anggota'] ?? $minAnggota)) : 1;
        $maxCadangan = $isTeam ? max(0, (int) ($data['max_cadangan'] ?? 1)) : 0;
        $isOnline = $request->boolean('is_online');

        $payload = [
            'organizer_id' => $data['organizer_id'] ?: null,
            'judul' => trim($data['judul']),
            'kategori' => $data['kategori'],
            'deskripsi' => trim($data['deskripsi']),
            'aturan' => isset($data['aturan']) ? trim($data['aturan']) : null,
            'hadiah' => isset($data['hadiah']) ? trim($data['hadiah']) : null,
            'poster_path' => $posterPath,
            'qris_path' => $qrisPath,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'tenggat_pendaftaran' => $data['tenggat_pendaftaran'],
            'is_online' => $isOnline,
            'lokasi' => $isOnline ? null : ($data['lokasi'] ?? null),
            'tautan_online' => $isOnline ? ($data['tautan_online'] ?? null) : null,
            'kontak_panitia' => $data['kontak_panitia'] ?? null,
            'tipe_pendaftaran' => $data['tipe_pendaftaran'],
            'min_anggota' => $minAnggota,
            'max_anggota' => $maxAnggota,
            'max_cadangan' => $maxCadangan,
            'kuota' => (int) $data['kuota'],
            'biaya' => (int) ($data['biaya'] ?? 0),
            'instruksi_pembayaran' => $data['instruksi_pembayaran'] ?? null,
            'pakai_bagan' => $request->boolean('pakai_bagan'),
            'pendaftaran_dibuka_manual' => $request->boolean('pendaftaran_dibuka_manual', true),
            'status_pengajuan' => $data['status_pengajuan'] ?? Event::APPROVAL_APPROVED,
        ];

        if (! $ignoreId) {
            $payload['slug'] = Event::generateUniqueSlug($payload['judul']);
        }

        return $payload;
    }
}
