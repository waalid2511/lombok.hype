<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(Request $request, Event $event): View
    {
        $statusFilter = trim((string) $request->query('status', ''));

        $registrations = $event->registrations()
            ->with('members')
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->get();

        return view('admin.registrations.index', [
            'event' => $event,
            'registrations' => $registrations,
            'statusFilter' => $statusFilter,
            'remainingSlots' => $event->remainingSlots(),
        ]);
    }

    public function verify(Registration $registration): RedirectResponse
    {
        $registration->update([
            'status' => Registration::STATUS_TERVERIFIKASI,
            'alasan_ditolak' => null,
            'terverifikasi_pada' => now(),
        ]);

        return back()->with('success', "Peserta \"{$registration->nama_tim_atau_peserta}\" ({$registration->kode}) berhasil diverifikasi.");
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_ditolak' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'alasan_ditolak.required' => 'Tuliskan alasan penolakan agar peserta dapat melihatnya di Cek Status.',
        ]);

        $registration->update([
            'status' => Registration::STATUS_DITOLAK,
            'alasan_ditolak' => trim($validated['alasan_ditolak']),
            'terverifikasi_pada' => null,
        ]);

        return back()->with('success', "Pendaftaran {$registration->kode} telah ditolak.");
    }

    public function proof(Registration $registration): BinaryFileResponse
    {
        if (! $registration->bukti_bayar_path || ! Storage::disk('local')->exists($registration->bukti_bayar_path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($registration->bukti_bayar_path));
    }

    public function exportCsv(Event $event): StreamedResponse
    {
        $registrations = $event->registrations()->with('members')->orderBy('id')->get();
        $filename = 'peserta-'.$event->slug.'.csv';

        return response()->streamDownload(function () use ($registrations) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening on Windows
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode',
                'Nama Tim / Peserta',
                'Nama Ketua',
                'WhatsApp',
                'Status',
                'Daftar Pemain (Nama | ID Game | Nickname)',
                'Waktu Daftar',
            ]);

            foreach ($registrations as $reg) {
                $membersText = $reg->members->map(function ($m) {
                    return trim("{$m->nama} ({$m->peran})".($m->id_game ? " | ID: {$m->id_game}" : '').($m->nickname ? " | Nick: {$m->nickname}" : ''));
                })->implode('; ');

                fputcsv($handle, [
                    $reg->kode,
                    $reg->nama_tim_atau_peserta,
                    $reg->nama_ketua,
                    $reg->whatsapp,
                    $reg->statusMeta()['label'],
                    $membersText,
                    $reg->created_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
