<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\View\View;

class EventController extends Controller
{
    public function show(Event $event): View
    {
        if ($event->status_pengajuan !== Event::APPROVAL_APPROVED) {
            abort(404);
        }

        $event->load(['organizer', 'announcements']);

        // Public participant list strictly exposes verified names only (no WA, no game IDs).
        $verifiedParticipants = $event->registrations()
            ->where('status', Registration::STATUS_TERVERIFIKASI)
            ->orderBy('terverifikasi_pada')
            ->orderBy('id')
            ->get(['id', 'event_id', 'nama_tim_atau_peserta', 'terverifikasi_pada']);

        $matchesByRound = collect();
        if ($event->pakai_bagan) {
            $matchesByRound = $event->matches()
                ->with([
                    'registrationA:id,nama_tim_atau_peserta',
                    'registrationB:id,nama_tim_atau_peserta',
                    'winner:id,nama_tim_atau_peserta',
                ])
                ->get()
                ->groupBy('babak');
        }

        $statusMeta = $event->statusMeta();
        $remainingSlots = $event->remainingSlots();

        return view('events.show', [
            'event' => $event,
            'statusMeta' => $statusMeta,
            'remainingSlots' => $remainingSlots,
            'verifiedParticipants' => $verifiedParticipants,
            'matchesByRound' => $matchesByRound,
        ]);
    }
}
