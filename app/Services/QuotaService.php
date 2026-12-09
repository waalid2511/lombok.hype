<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\Setting;
use App\Support\PhoneHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuotaService
{
    public function holdHours(): int
    {
        return max(1, (int) (Setting::getValue('verification_hold_hours', '24') ?? 24));
    }

    /**
     * Count slots occupied by verified registrations plus pending registrations within hold window.
     */
    public function occupiedSlotsCount(Event $event): int
    {
        $now = now();
        $holdCutoff = $now->copy()->subHours($this->holdHours());

        return Registration::query()
            ->where('event_id', $event->id)
            ->where(function ($query) use ($now, $holdCutoff) {
                $query->where('status', Registration::STATUS_TERVERIFIKASI)
                    ->orWhere(function ($q) use ($holdCutoff) {
                        $q->where('status', Registration::STATUS_MENUNGGU_VERIFIKASI)
                            ->where('created_at', '>=', $holdCutoff);
                    })
                    ->orWhere(function ($q) use ($now) {
                        $q->where('status', Registration::STATUS_MENUNGGU_PEMBAYARAN)
                            ->where(function ($sub) use ($now) {
                                $sub->whereNull('batas_waktu_bayar')
                                    ->orWhere('batas_waktu_bayar', '>=', $now);
                            });
                    });
            })
            ->count();
    }

    /**
     * Register a team or individual safely with row-level locking to prevent overbooking.
     *
     * @param  array{
     *   nama_tim_atau_peserta: string,
     *   nama_ketua?: ?string,
     *   whatsapp: string,
     *   bukti_bayar_path?: ?string,
     *   members?: array<int, array{nama: string, id_game?: ?string, nickname?: ?string, peran?: string}>
     * }  $payload
     *
     * @throws ValidationException
     */
    public function registerParticipant(Event $event, array $payload): Registration
    {
        return DB::transaction(function () use ($event, $payload): Registration {
            $lockedEvent = Event::query()
                ->whereKey($event->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedEvent->status_pengajuan !== Event::APPROVAL_APPROVED) {
                throw ValidationException::withMessages([
                    'event' => 'Event ini belum dibuka untuk umum.',
                ]);
            }

            if (! $lockedEvent->pendaftaran_dibuka_manual) {
                throw ValidationException::withMessages([
                    'event' => 'Pendaftaran event ini sedang ditutup oleh panitia.',
                ]);
            }

            $now = now();
            if ($lockedEvent->tenggat_pendaftaran && $now->greaterThan($lockedEvent->tenggat_pendaftaran)) {
                throw ValidationException::withMessages([
                    'event' => 'Maaf, tenggat pendaftaran sudah lewat.',
                ]);
            }

            if ($lockedEvent->tanggal_mulai && $now->greaterThanOrEqualTo($lockedEvent->tanggal_mulai)) {
                throw ValidationException::withMessages([
                    'event' => 'Maaf, event sudah dimulai sehingga pendaftaran ditutup.',
                ]);
            }

            $occupied = $this->occupiedSlotsCount($lockedEvent);
            if ($occupied >= $lockedEvent->kuota) {
                throw ValidationException::withMessages([
                    'kuota' => 'Maaf, kuota pendaftaran baru saja penuh.',
                ]);
            }

            $teamOrName = trim($payload['nama_tim_atau_peserta']);
            $normalizedName = mb_strtolower($teamOrName);

            $duplicateNameExists = Registration::query()
                ->where('event_id', $lockedEvent->id)
                ->where('status', '!=', Registration::STATUS_DITOLAK)
                ->whereRaw('LOWER(nama_tim_atau_peserta) = ?', [$normalizedName])
                ->exists();

            if ($duplicateNameExists) {
                $label = $lockedEvent->isTeamEvent() ? 'Nama tim' : 'Nama peserta';
                throw ValidationException::withMessages([
                    'nama_tim_atau_peserta' => "{$label} \"{$teamOrName}\" sudah terdaftar di event ini. Gunakan nama lain.",
                ]);
            }

            $members = $payload['members'] ?? [];
            $submittedGameIds = [];
            foreach ($members as $index => $member) {
                $gameId = trim((string) ($member['id_game'] ?? ''));
                if ($gameId === '') {
                    continue;
                }

                $lowerGameId = mb_strtolower($gameId);
                if (in_array($lowerGameId, $submittedGameIds, true)) {
                    throw ValidationException::withMessages([
                        "members.{$index}.id_game" => "ID game \"{$gameId}\" ditulis lebih dari satu kali dalam tim Anda.",
                    ]);
                }
                $submittedGameIds[] = $lowerGameId;

                $duplicateGameId = RegistrationMember::query()
                    ->join('registrations', 'registrations.id', '=', 'registration_members.registration_id')
                    ->where('registration_members.event_id', $lockedEvent->id)
                    ->where('registrations.status', '!=', Registration::STATUS_DITOLAK)
                    ->whereRaw('LOWER(registration_members.id_game) = ?', [$lowerGameId])
                    ->exists();

                if ($duplicateGameId) {
                    throw ValidationException::withMessages([
                        "members.{$index}.id_game" => "ID game \"{$gameId}\" sudah dipakai peserta lain di event ini.",
                    ]);
                }
            }

            $proofPath = $payload['bukti_bayar_path'] ?? null;
            $status = ($lockedEvent->isPaid() && empty($proofPath))
                ? Registration::STATUS_MENUNGGU_PEMBAYARAN
                : Registration::STATUS_MENUNGGU_VERIFIKASI;

            $registration = Registration::create([
                'event_id' => $lockedEvent->id,
                'kode' => Registration::generateUniqueCode(),
                'nama_tim_atau_peserta' => $teamOrName,
                'nama_ketua' => $payload['nama_ketua'] ?? null,
                'whatsapp' => PhoneHelper::normalize($payload['whatsapp']),
                'status' => $status,
                'bukti_bayar_path' => $proofPath,
                'batas_waktu_bayar' => $now->copy()->addHours($this->holdHours()),
            ]);

            foreach ($members as $member) {
                $registration->members()->create([
                    'event_id' => $lockedEvent->id,
                    'nama' => trim($member['nama']),
                    'id_game' => isset($member['id_game']) && trim((string) $member['id_game']) !== ''
                        ? trim((string) $member['id_game'])
                        : null,
                    'nickname' => isset($member['nickname']) && trim((string) $member['nickname']) !== ''
                        ? trim((string) $member['nickname'])
                        : null,
                    'peran' => $member['peran'] ?? 'anggota',
                ]);
            }

            return $registration->load('members', 'event');
        });
    }
}
