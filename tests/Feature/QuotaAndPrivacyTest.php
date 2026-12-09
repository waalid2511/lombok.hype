<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Organizer;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class QuotaAndPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private function createTeamEvent(array $overrides = []): Event
    {
        $organizer = Organizer::create([
            'nama' => 'Panitia Uji',
            'whatsapp' => '081200001111',
            'email' => 'uji@lombokhype.id',
            'instagram_url' => '@panitiauji',
        ]);

        return Event::create(array_merge([
            'organizer_id' => $organizer->id,
            'slug' => 'mlbb-test-'.uniqid(),
            'judul' => 'Turnamen MLBB Uji Coba',
            'kategori' => 'Esports',
            'deskripsi' => 'Turnamen uji coba validasi kuota dan privasi.',
            'tanggal_mulai' => now()->addDays(5),
            'tanggal_selesai' => now()->addDays(6),
            'tenggat_pendaftaran' => now()->addDays(3),
            'lokasi' => 'Mataram',
            'is_online' => false,
            'tipe_pendaftaran' => Event::TYPE_TEAM,
            'min_anggota' => 2,
            'max_anggota' => 5,
            'max_cadangan' => 1,
            'kuota' => 2,
            'biaya' => 0,
            'status_pengajuan' => Event::APPROVAL_APPROVED,
            'pendaftaran_dibuka_manual' => true,
        ], $overrides));
    }

    public function test_quota_limit_and_last_slot_race_prevents_overbooking(): void
    {
        $event = $this->createTeamEvent(['kuota' => 2]);
        $quotaService = app(QuotaService::class);

        $quotaService->registerParticipant($event, [
            'nama_tim_atau_peserta' => 'Tim Pertama',
            'nama_ketua' => 'Ketua Satu',
            'whatsapp' => '081234560001',
            'members' => [
                ['nama' => 'P1', 'id_game' => '11111', 'peran' => 'ketua'],
                ['nama' => 'P2', 'id_game' => '11112', 'peran' => 'anggota'],
            ],
        ]);

        // Last remaining slot claimed by second participant
        $quotaService->registerParticipant($event, [
            'nama_tim_atau_peserta' => 'Tim Kedua',
            'nama_ketua' => 'Ketua Dua',
            'whatsapp' => '081234560002',
            'members' => [
                ['nama' => 'P3', 'id_game' => '22221', 'peran' => 'ketua'],
                ['nama' => 'P4', 'id_game' => '22222', 'peran' => 'anggota'],
            ],
        ]);

        $this->assertSame(0, $event->remainingSlots());
        $this->assertSame('pendaftaran_penuh', $event->displayStatusKey());

        // Third participant competing for last slot must be rejected cleanly
        $this->expectException(ValidationException::class);
        $quotaService->registerParticipant($event, [
            'nama_tim_atau_peserta' => 'Tim Ketiga',
            'nama_ketua' => 'Ketua Tiga',
            'whatsapp' => '081234560003',
            'members' => [
                ['nama' => 'P5', 'id_game' => '33331', 'peran' => 'ketua'],
                ['nama' => 'P6', 'id_game' => '33332', 'peran' => 'anggota'],
            ],
        ]);
    }

    public function test_duplicate_team_name_and_game_id_are_rejected_per_event(): void
    {
        $event = $this->createTeamEvent(['kuota' => 10]);
        $quotaService = app(QuotaService::class);

        $quotaService->registerParticipant($event, [
            'nama_tim_atau_peserta' => 'Sasak Esports',
            'nama_ketua' => 'Lalu Ahmad',
            'whatsapp' => '081234560010',
            'members' => [
                ['nama' => 'Pemain A', 'id_game' => '998877', 'peran' => 'ketua'],
                ['nama' => 'Pemain B', 'id_game' => '998878', 'peran' => 'anggota'],
            ],
        ]);

        // Case-insensitive duplicate team name
        try {
            $quotaService->registerParticipant($event, [
                'nama_tim_atau_peserta' => 'sasak esports',
                'nama_ketua' => 'Budi',
                'whatsapp' => '081234560011',
                'members' => [
                    ['nama' => 'Pemain C', 'id_game' => '776655', 'peran' => 'ketua'],
                    ['nama' => 'Pemain D', 'id_game' => '776656', 'peran' => 'anggota'],
                ],
            ]);
            $this->fail('Duplikasi nama tim seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('nama_tim_atau_peserta', $e->errors());
        }

        // Duplicate game ID
        try {
            $quotaService->registerParticipant($event, [
                'nama_tim_atau_peserta' => 'Tim Beda',
                'nama_ketua' => 'Rizky',
                'whatsapp' => '081234560012',
                'members' => [
                    ['nama' => 'Pemain E', 'id_game' => '998877', 'peran' => 'ketua'],
                    ['nama' => 'Pemain F', 'id_game' => '554433', 'peran' => 'anggota'],
                ],
            ]);
            $this->fail('Duplikasi ID game seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('members.0.id_game', $e->errors());
        }
    }

    public function test_expired_deadline_blocks_registration(): void
    {
        $event = $this->createTeamEvent([
            'tenggat_pendaftaran' => now()->subHour(),
            'tanggal_mulai' => now()->addDays(2),
            'tanggal_selesai' => now()->addDays(3),
        ]);

        $this->assertSame('pendaftaran_ditutup', $event->displayStatusKey());
        $this->assertFalse($event->canRegister());

        $this->get(route('events.register.create', $event))
            ->assertRedirect(route('events.show', $event));

        $response = $this->post(route('events.register.store', $event), [
            'nama_tim_atau_peserta' => 'Tim Telat',
            'nama_ketua' => 'Ketua Telat',
            'whatsapp' => '081234560099',
            'setuju' => '1',
            'members' => [
                ['nama' => 'A1', 'id_game' => '1001', 'peran' => 'ketua'],
                ['nama' => 'A2', 'id_game' => '1002', 'peran' => 'anggota'],
            ],
        ]);

        $response->assertSessionHasErrors('event');
    }

    public function test_private_data_never_leaks_on_public_pages(): void
    {
        $event = $this->createTeamEvent([
            'kontak_panitia' => 'Instagram @panitiauji',
        ]);

        $reg = Registration::create([
            'event_id' => $event->id,
            'kode' => 'EVT-777888',
            'nama_tim_atau_peserta' => 'Tim Publik Terverifikasi',
            'nama_ketua' => 'Rahasia Ketua',
            'whatsapp' => '081987654321',
            'status' => Registration::STATUS_TERVERIFIKASI,
            'terverifikasi_pada' => now(),
        ]);

        RegistrationMember::create([
            'registration_id' => $reg->id,
            'event_id' => $event->id,
            'nama' => 'Pemain Rahasia',
            'id_game' => 'SECRETGAMEID999',
            'nickname' => 'SecretNick',
            'peran' => 'ketua',
        ]);

        $detailResponse = $this->get(route('events.show', $event));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Tim Publik Terverifikasi');
        $detailResponse->assertDontSee('081987654321');
        $detailResponse->assertDontSee('SECRETGAMEID999');
        $detailResponse->assertDontSee('081200001111'); // organizer private WA
    }
}
