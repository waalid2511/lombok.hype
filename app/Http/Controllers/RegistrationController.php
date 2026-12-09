<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Services\MediaUploadService;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(Event $event): View|RedirectResponse
    {
        if ($event->status_pengajuan !== Event::APPROVAL_APPROVED) {
            abort(404);
        }

        if (! $event->canRegister()) {
            return redirect()
                ->route('events.show', $event)
                ->with('error', 'Pendaftaran untuk event ini sedang tidak dibuka ('.$event->statusMeta()['label'].').');
        }

        return view('events.register', [
            'event' => $event,
            'remainingSlots' => $event->remainingSlots(),
        ]);
    }

    public function store(
        StoreRegistrationRequest $request,
        Event $event,
        QuotaService $quotaService,
        MediaUploadService $mediaService
    ): RedirectResponse {
        if ($event->status_pengajuan !== Event::APPROVAL_APPROVED) {
            abort(404);
        }

        $validated = $request->validated();

        $proofPath = null;
        if ($request->hasFile('bukti_bayar')) {
            $proofPath = $mediaService->storePrivateProof($request->file('bukti_bayar'));
        }

        if ($event->isTeamEvent()) {
            $members = array_values($validated['members'] ?? []);
            $namaKetua = $validated['nama_ketua'];
        } else {
            $namaKetua = $validated['nama_tim_atau_peserta'];
            $firstMember = $validated['members'][0] ?? [];
            $members = [[
                'nama' => $validated['nama_tim_atau_peserta'],
                'id_game' => $firstMember['id_game'] ?? null,
                'nickname' => $firstMember['nickname'] ?? null,
                'peran' => 'ketua',
            ]];
        }

        try {
            $registration = $quotaService->registerParticipant($event, [
                'nama_tim_atau_peserta' => $validated['nama_tim_atau_peserta'],
                'nama_ketua' => $namaKetua,
                'whatsapp' => $validated['whatsapp'],
                'bukti_bayar_path' => $proofPath,
                'members' => $members,
            ]);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        }

        return redirect()->route('registrations.success', ['kode' => $registration->kode]);
    }

    public function success(string $kode): View
    {
        $registration = Registration::query()
            ->where('kode', strtoupper($kode))
            ->with(['event', 'members'])
            ->firstOrFail();

        return view('registrations.success', [
            'registration' => $registration,
            'event' => $registration->event,
            'statusMeta' => $registration->statusMeta(),
        ]);
    }
}
