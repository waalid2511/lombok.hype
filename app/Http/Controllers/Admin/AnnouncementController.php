<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Event $event): View
    {
        return view('admin.announcements.index', [
            'event' => $event,
            'announcements' => $event->announcements()->get(),
        ]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'min:3', 'max:150'],
            'isi' => ['required', 'string', 'min:5', 'max:3000'],
            'is_pinned' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul pengumuman belum diisi.',
            'isi.required' => 'Isi pengumuman belum diisi.',
        ]);

        $event->announcements()->create([
            'judul' => trim($validated['judul']),
            'isi' => trim($validated['isi']),
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function destroy(Event $event, Announcement $announcement): RedirectResponse
    {
        if ($announcement->event_id !== $event->id) {
            abort(404);
        }

        $announcement->delete();

        return back()->with('success', 'Pengumuman dihapus.');
    }
}
