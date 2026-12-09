<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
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
        /** @var Event $event */
        $event = $this->route('event');

        $rules = [
            'nama_tim_atau_peserta' => ['required', 'string', 'min:2', 'max:120'],
            'whatsapp' => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{7,13}$/'],
            'setuju' => ['accepted'],
        ];

        if ($event->isTeamEvent()) {
            $maxTotal = $event->max_anggota + $event->max_cadangan;
            $rules['nama_ketua'] = ['required', 'string', 'min:2', 'max:120'];
            $rules['members'] = ['required', 'array', 'min:'.$event->min_anggota, 'max:'.$maxTotal];
            $rules['members.*.nama'] = ['required', 'string', 'min:2', 'max:120'];
            $rules['members.*.id_game'] = [$event->kategori === 'Esports' ? 'required' : 'nullable', 'string', 'max:80'];
            $rules['members.*.nickname'] = ['nullable', 'string', 'max:80'];
            $rules['members.*.peran'] = ['required', 'in:ketua,anggota,cadangan'];
        } else {
            $rules['members'] = ['nullable', 'array', 'max:1'];
            $rules['members.0.id_game'] = ['nullable', 'string', 'max:80'];
            $rules['members.0.nickname'] = ['nullable', 'string', 'max:80'];
        }

        if ($event->isPaid()) {
            $rules['bukti_bayar'] = ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'];
        } else {
            $rules['bukti_bayar'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_tim_atau_peserta.required' => 'Nama belum diisi. Contoh: Sasak Squad atau Budi Santoso.',
            'nama_tim_atau_peserta.min' => 'Nama terlalu pendek, minimal 2 huruf.',
            'nama_ketua.required' => 'Nama ketua tim belum diisi. Contoh: Lalu Ahmad.',
            'whatsapp.required' => 'Nomor WhatsApp belum diisi. Contoh: 081234567890.',
            'whatsapp.regex' => 'Format nomor WhatsApp kurang tepat. Gunakan angka diawali 08 atau 628, contoh: 081234567890.',
            'members.required' => 'Data pemain belum lengkap.',
            'members.min' => 'Jumlah pemain belum memenuhi batas minimal event ini.',
            'members.max' => 'Jumlah pemain melebihi batas maksimal event ini.',
            'members.*.nama.required' => 'Nama lengkap pemain belum diisi.',
            'members.*.id_game.required' => 'ID Game pemain wajib diisi untuk event Esports.',
            'bukti_bayar.required' => 'Bukti pembayaran wajib diunggah untuk event berbayar.',
            'bukti_bayar.mimes' => 'Format bukti bayar harus JPG, PNG, atau WEBP.',
            'bukti_bayar.max' => 'Ukuran gambar bukti bayar maksimal 3 MB.',
            'setuju.accepted' => 'Silakan centang persetujuan data dan aturan event terlebih dahulu.',
        ];
    }
}
