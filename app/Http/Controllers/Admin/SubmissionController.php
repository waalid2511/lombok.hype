<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', Event::APPROVAL_PENDING);

        $events = Event::query()
            ->with('organizer')
            ->when(in_array($status, [Event::APPROVAL_PENDING, Event::APPROVAL_APPROVED, Event::APPROVAL_REJECTED], true), function ($q) use ($status) {
                $q->where('status_pengajuan', $status);
            })
            ->latest()
            ->get();

        return view('admin.submissions.index', [
            'events' => $events,
            'status' => $status,
        ]);
    }

    public function approve(Event $event): RedirectResponse
    {
        $event->update([
            'status_pengajuan' => Event::APPROVAL_APPROVED,
            'alasan_ditolak' => null,
        ]);

        return back()->with('success', "Event \"{$event->judul}\" telah disetujui dan tayang di halaman publik.");
    }

    public function reject(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_ditolak' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan_ditolak.required' => 'Tuliskan alasan penolakan agar penyelenggara mengerti.',
        ]);

        $event->update([
            'status_pengajuan' => Event::APPROVAL_REJECTED,
            'alasan_ditolak' => trim($validated['alasan_ditolak']),
        ]);

        return back()->with('success', "Pengajuan event \"{$event->judul}\" ditolak.");
    }
}
