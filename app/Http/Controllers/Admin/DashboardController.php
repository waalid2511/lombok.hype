<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingEventsCount = Event::query()
            ->where('status_pengajuan', Event::APPROVAL_PENDING)
            ->count();

        $pendingRegistrationsCount = Registration::query()
            ->whereIn('status', [
                Registration::STATUS_MENUNGGU_VERIFIKASI,
                Registration::STATUS_MENUNGGU_PEMBAYARAN,
            ])
            ->count();

        $activeEventsCount = Event::query()
            ->approved()
            ->where('tanggal_selesai', '>=', now())
            ->count();

        $totalParticipantsCount = Registration::query()
            ->where('status', Registration::STATUS_TERVERIFIKASI)
            ->count();

        $recentSubmissions = Event::query()
            ->with('organizer')
            ->where('status_pengajuan', Event::APPROVAL_PENDING)
            ->latest()
            ->limit(5)
            ->get();

        $recentPendingPayments = Registration::query()
            ->with('event')
            ->where('status', Registration::STATUS_MENUNGGU_VERIFIKASI)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'pendingEventsCount' => $pendingEventsCount,
            'pendingRegistrationsCount' => $pendingRegistrationsCount,
            'activeEventsCount' => $activeEventsCount,
            'totalParticipantsCount' => $totalParticipantsCount,
            'recentSubmissions' => $recentSubmissions,
            'recentPendingPayments' => $recentPendingPayments,
        ]);
    }
}
