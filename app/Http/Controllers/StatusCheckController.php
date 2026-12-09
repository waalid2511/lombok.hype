<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\MediaUploadService;
use App\Support\PhoneHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusCheckController extends Controller
{
    public function index(Request $request): View
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $whatsappInput = trim((string) $request->query('whatsapp', ''));
        $searched = $kode !== '' || $whatsappInput !== '';
        $registration = null;
        $lookupError = null;

        if ($searched) {
            if ($kode === '' || $whatsappInput === '') {
                $lookupError = 'Masukkan kode pendaftaran dan nomor WhatsApp secara bersamaan. Contoh kode: EVT-100101.';
            } else {
                $normalizedWa = PhoneHelper::normalize($whatsappInput);
                $registration = Registration::query()
                    ->where('kode', $kode)
                    ->where('whatsapp', $normalizedWa)
                    ->with('event')
                    ->first();

                if (! $registration) {
                    $lookupError = 'Data pendaftaran tidak ditemukan. Periksa kembali kode pendaftaran dan nomor WhatsApp yang Anda daftarkan.';
                }
            }
        }

        return view('status.index', [
            'kode' => $kode,
            'whatsapp' => $whatsappInput,
            'searched' => $searched,
            'registration' => $registration,
            'lookupError' => $lookupError,
        ]);
    }

    public function uploadProof(Request $request, MediaUploadService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string'],
            'whatsapp' => ['required', 'string'],
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'bukti_bayar.required' => 'Pilih gambar bukti pembayaran terlebih dahulu.',
            'bukti_bayar.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'bukti_bayar.max' => 'Ukuran gambar maksimal 3 MB.',
        ]);

        $kode = strtoupper(trim($validated['kode']));
        $normalizedWa = PhoneHelper::normalize($validated['whatsapp']);

        $registration = Registration::query()
            ->where('kode', $kode)
            ->where('whatsapp', $normalizedWa)
            ->firstOrFail();

        if ($registration->status !== Registration::STATUS_MENUNGGU_PEMBAYARAN) {
            return back()->with('error', 'Bukti pembayaran hanya dapat dikirim ulang jika status masih Menunggu Pembayaran.');
        }

        $path = $mediaService->storePrivateProof($request->file('bukti_bayar'));

        $registration->update([
            'bukti_bayar_path' => $path,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        return redirect()
            ->route('status.index', ['kode' => $kode, 'whatsapp' => $validated['whatsapp']])
            ->with('success', 'Bukti pembayaran berhasil dikirim! Panitia akan segera memeriksanya.');
    }
}
