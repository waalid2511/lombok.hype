<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventMatch;
use App\Models\Registration;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BracketController extends Controller
{
    public function index(Event $event): View
    {
        $matchesByRound = $event->matches()
            ->with(['registrationA', 'registrationB', 'winner'])
            ->get()
            ->groupBy('babak');

        $verifiedCount = $event->registrations()
            ->where('status', Registration::STATUS_TERVERIFIKASI)
            ->count();

        return view('admin.brackets.index', [
            'event' => $event,
            'matchesByRound' => $matchesByRound,
            'verifiedCount' => $verifiedCount,
        ]);
    }

    public function generate(Request $request, Event $event, BracketService $bracketService): RedirectResponse
    {
        $validated = $request->validate([
            'urutan' => ['required', 'in:acak,urut'],
        ]);

        try {
            $bracketService->generateSingleElimination($event, $validated['urutan']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('success', 'Bagan sistem gugur berhasil dibuat dari peserta terverifikasi!');
    }

    public function updateMatch(Request $request, Event $event, EventMatch $match, BracketService $bracketService): RedirectResponse
    {
        if ($match->event_id !== $event->id) {
            abort(404);
        }

        $validated = $request->validate([
            'jadwal' => ['nullable', 'date'],
            'skor_a' => ['nullable', 'integer', 'min:0', 'max:999'],
            'skor_b' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        if (array_key_exists('jadwal', $validated)) {
            $match->update([
                'jadwal' => $validated['jadwal'] ?: null,
            ]);
        }

        if ($validated['skor_a'] !== null && $validated['skor_b'] !== null) {
            try {
                $bracketService->recordResult($match, (int) $validated['skor_a'], (int) $validated['skor_b']);
            } catch (ValidationException $e) {
                return back()->withErrors($e->errors());
            }

            return back()->with('success', "Skor Partai #{$match->urutan} ({$match->nama_babak}) disimpan dan pemenang otomatis maju ke babak berikutnya.");
        }

        return back()->with('success', "Jadwal Partai #{$match->urutan} diperbarui.");
    }
}
