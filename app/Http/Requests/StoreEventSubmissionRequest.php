<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'organizer_nama' => ['required', 'string', 'min:2', 'max:120'],
            'organizer_whatsapp' => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{7,13}$/'],
            'organizer_email' => ['required', 'email', 'max:150'],
            'organizer_instagram' => ['required', 'string', 'max:255'],

            'judul' => ['required', 'string', 'min:4', 'max:150'],
            'kategori' => ['required', Rule::in(Event::CATEGORIES)],
            'deskripsi' => ['required', 'string', 'min:15', 'max:5000'],
            'aturan' => ['nullable', 'string', 'max:3000'],
            'hadiah' => ['nullable', 'string', 'max:2000'],

            'tanggal_mulai' => ['required', 'date', 'after:now'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'tenggat_pendaftaran' => ['required', 'date', 'before_or_equal:tanggal_mulai'],

            'is_online' => ['nullable', 'boolean'],
            'lokasi' => ['required_without:is_online', 'nullable', 'string', 'max:200'],
            'tautan_online' => ['nullable', 'string', 'max:255'],
            'kontak_panitia' => ['nullable', 'string', 'max:200'],

            'tipe_pendaftaran' => ['required', Rule::in([Event::TYPE_TEAM, Event::TYPE_INDIVIDUAL])],
            'min_anggota' => ['nullable', 'integer', 'min:1', 'max:20'],
            'max_anggota' => ['nullable', 'integer', 'min:1', 'max:20'],
            'max_cadangan' => ['nullable', 'integer', 'min:0', 'max:5'],
            'kuota' => ['required', 'integer', 'min:2', 'max:5000'],
            'biaya' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1500'],

            'poster' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'qris' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'pakai_bagan' => ['nullable', 'boolean'],
            'setuju' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'organizer_nama.required' => 'Nama penyelenggara belum diisi. Contoh: Komunitas MLBB Mataram.',
            'organizer_whatsapp.required' => 'Nomor WhatsApp penyelenggara belum diisi. Contoh: 081234567890.',
            'organizer_whatsapp.regex' => 'Format WhatsApp kurang tepat. Gunakan awalan 08 atau 628, contoh: 081234567890.',
            'organizer_email.required' => 'Email belum diisi. Contoh: panitia@komunitas.id.',
            'organizer_email.email' => 'Format email kurang tepat. Contoh: panitia@komunitas.id.',
            'organizer_instagram.required' => 'Tautan atau username Instagram wajib diisi untuk verifikasi keaslian.',
            'judul.required' => 'Nama event belum diisi. Contoh: Turnamen Futsal Pelajar Mataram.',
            'kategori.required' => 'Pilih kategori event terlebih dahulu.',
            'deskripsi.required' => 'Deskripsi singkat event belum diisi.',
            'deskripsi.min' => 'Deskripsi event minimal 15 karakter agar calon peserta mudah memahami.',
            'tanggal_mulai.required' => 'Tanggal dan jam mulai event belum diisi.',
            'tanggal_mulai.after' => 'Tanggal mulai harus berada di waktu mendatang.',
            'tanggal_selesai.required' => 'Tanggal dan jam selesai event belum diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'tenggat_pendaftaran.required' => 'Tenggat pendaftaran belum diisi.',
            'tenggat_pendaftaran.before_or_equal' => 'Tenggat pendaftaran maksimal sama dengan tanggal mulai event.',
            'lokasi.required_without' => 'Lokasi event wajib diisi jika event dilaksanakan secara offline.',
            'kuota.required' => 'Kuota peserta atau tim belum diisi. Contoh: 16.',
            'kuota.min' => 'Kuota minimal adalah 2 peserta/tim.',
            'poster.mimes' => 'Poster harus berformat JPG, PNG, atau WEBP.',
            'poster.max' => 'Ukuran poster maksimal 3 MB.',
            'qris.mimes' => 'Gambar QRIS harus berformat JPG, PNG, atau WEBP.',
            'qris.max' => 'Ukuran gambar QRIS maksimal 3 MB.',
            'setuju.accepted' => 'Centang persetujuan syarat penayangan terlebih dahulu.',
        ];
    }
}
