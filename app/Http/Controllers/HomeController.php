<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $events = Event::query()
            ->approved()
            ->with('organizer')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '' && in_array($kategori, Event::CATEGORIES, true), function ($query) use ($kategori) {
                $query->where('kategori', $kategori);
            })
            ->get()
            ->filter(function (Event $event) use ($statusFilter) {
                if ($statusFilter === '') {
                    return true;
                }

                return $event->displayStatusKey() === $statusFilter;
            })
            ->sortBy(function (Event $event) {
                $order = $event->statusMeta()['sort_order'];
                $timestamp = $event->tanggal_mulai?->timestamp ?? 0;

                // Selesai events sorted newest first; active/upcoming sorted soonest first
                $secondary = $order === 5 ? -$timestamp : $timestamp;

                return sprintf('%02d-%015d', $order, $secondary + 10000000000);
            })
            ->values();

        return view('home', [
            'events' => $events,
            'search' => $search,
            'kategori' => $kategori,
            'statusFilter' => $statusFilter,
            'categories' => Event::CATEGORIES,
            'statusOptions' => [
                'pendaftaran_dibuka' => 'Pendaftaran Dibuka',
                'sedang_berlangsung' => 'Sedang Berlangsung',
                'pendaftaran_penuh' => 'Pendaftaran Penuh',
                'pendaftaran_ditutup' => 'Pendaftaran Ditutup',
                'selesai' => 'Selesai',
            ],
        ]);
    }
}
