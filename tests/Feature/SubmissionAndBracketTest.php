<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Services\BracketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionAndBracketTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitted_event_stays_hidden_until_admin_approves(): void
    {
        $response = $this->post(route('submit-event.store'), [
            'organizer_nama' => 'Komunitas Basket Lombok',
            'organizer_whatsapp' => '081234569988',
            'organizer_email' => 'basket@lombok.id',
            'organizer_instagram' => '@basketlombok',
            'judul' => 'Lombok Streetball 3x3',
            'kategori' => 'Olahraga',
            'deskripsi' => 'Turnamen basket 3x3 terbuka untuk komunitas di Mataram.',
            'tanggal_mulai' => now()->addDays(15)->format('Y-m-d\TH:i'),
            'tanggal_selesai' => now()->addDays(16)->format('Y-m-d\TH:i'),
            'tenggat_pendaftaran' => now()->addDays(12)->format('Y-m-d\TH:i'),
            'lokasi' => 'Lapangan Basket Mataram',
            'tipe_pendaftaran' => 'tim',
            'min_anggota' => 3,
            'max_anggota' => 4,
            'max_cadangan' => 1,
            'kuota' => 16,
            'biaya' => 0,
            'setuju' => '1',
        ]);

        $response->assertRedirect(route('submit-event.submitted'));
        $event = Event::query()->where('judul', 'Lombok Streetball 3x3')->firstOrFail();
        $this->assertSame(Event::APPROVAL_PENDING, $event->status_pengajuan);

        // Must NOT be visible on homepage or public detail
        $this->get('/')->assertOk()->assertDontSee('Lombok Streetball 3x3');
        $this->get(route('events.show', $event))->assertNotFound();

        // Admin approves
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->post(route('admin.submissions.approve', $event))
            ->assertRedirect();

        $this->get('/')->assertOk()->assertSee('Lombok Streetball 3x3');
        $this->get(route('events.show', $event))->assertOk()->assertSee('Lombok Streetball 3x3');
    }

    public function test_bracket_generation_and_winner_progression(): void
    {
        $event = Event::create([
            'slug' => 'turnamen-bracket-test',
            'judul' => 'Turnamen Bagan Test',
            'kategori' => 'Esports',
            'deskripsi' => 'Uji coba pembuatan bagan dan kemajuan pemenang.',
            'tanggal_mulai' => now()->addDays(3),
            'tanggal_selesai' => now()->addDays(4),
            'tenggat_pendaftaran' => now()->addDay(),
            'lokasi' => 'Mataram',
            'tipe_pendaftaran' => Event::TYPE_TEAM,
            'min_anggota' => 5,
            'max_anggota' => 5,
            'max_cadangan' => 0,
            'kuota' => 8,
            'biaya' => 0,
            'pakai_bagan' => true,
            'status_pengajuan' => Event::APPROVAL_APPROVED,
            'pendaftaran_dibuka_manual' => true,
        ]);

        $teams = [];
        for ($i = 1; $i <= 4; $i++) {
            $teams[] = Registration::create([
                'event_id' => $event->id,
                'kode' => "EVT-90000{$i}",
                'nama_tim_atau_peserta' => "Tim {$i}",
                'nama_ketua' => "Ketua {$i}",
                'whatsapp' => "0812000000{$i}",
                'status' => Registration::STATUS_TERVERIFIKASI,
                'terverifikasi_pada' => now(),
            ]);
        }

        $bracketService = app(BracketService::class);
        $matches = $bracketService->generateSingleElimination($event, 'urut');

        // 4 teams => 2 Semifinal + 1 Final = 3 matches
        $this->assertCount(3, $matches);
        $semis = $matches->where('babak', 1)->values();
        $final = $matches->where('babak', 2)->first();

        $this->assertSame('Semifinal', $semis[0]->nama_babak);
        $this->assertSame('Final', $final->nama_babak);

        // Record Semi 1 (Tim 1 beats Tim 2: 2-0) and Semi 2 (Tim 4 beats Tim 3: 2-1)
        $bracketService->recordResult($semis[0], 2, 0);
        $bracketService->recordResult($semis[1], 1, 2);

        $final->refresh();
        $this->assertSame($teams[0]->id, $final->registration_a_id);
        $this->assertSame($teams[3]->id, $final->registration_b_id);

        // Public event detail page displays Final matchup cleanly
        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Semifinal')
            ->assertSee('Final')
            ->assertSee('Tim 1')
            ->assertSee('Tim 4');
    }
}
