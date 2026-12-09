<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationAndStatusFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_public_registration_to_status_check_and_admin_verification(): void
    {
        Storage::fake('local');

        $event = Event::create([
            'slug' => 'lomba-lari-lombok',
            'judul' => 'Lomba Lari Lombok 5K',
            'kategori' => 'Olahraga',
            'deskripsi' => 'Lari pagi bersama komunitas di Mataram.',
            'tanggal_mulai' => now()->addDays(6),
            'tanggal_selesai' => now()->addDays(6)->addHours(3),
            'tenggat_pendaftaran' => now()->addDays(4),
            'lokasi' => 'Taman Sangkareang',
            'is_online' => false,
            'tipe_pendaftaran' => Event::TYPE_INDIVIDUAL,
            'min_anggota' => 1,
            'max_anggota' => 1,
            'max_cadangan' => 0,
            'kuota' => 20,
            'biaya' => 25000,
            'instruksi_pembayaran' => 'BCA 1234567890',
            'status_pengajuan' => Event::APPROVAL_APPROVED,
            'pendaftaran_dibuka_manual' => true,
        ]);

        // 1. Layperson sees event on homepage & detail page
        $this->get('/')->assertOk()->assertSee('Lomba Lari Lombok 5K');
        $this->get(route('events.show', $event))->assertOk()->assertSee('Daftar Sekarang');
        $this->get(route('events.register.create', $event))->assertOk();

        // 2. Submit registration with valid payment proof image
        $proof = UploadedFile::fake()->image('bukti.jpg', 400, 400)->size(500);
        $response = $this->post(route('events.register.store', $event), [
            'nama_tim_atau_peserta' => 'Lalu Rizky',
            'whatsapp' => '+6281234567890',
            'bukti_bayar' => $proof,
            'setuju' => '1',
        ]);

        $registration = Registration::query()->firstOrFail();
        $this->assertMatchesRegularExpression('/^EVT-\d{6}$/', $registration->kode);
        $this->assertSame('081234567890', $registration->whatsapp);
        $this->assertSame(Registration::STATUS_MENUNGGU_VERIFIKASI, $registration->status);
        Storage::disk('local')->assertExists($registration->bukti_bayar_path);

        $response->assertRedirect(route('registrations.success', ['kode' => $registration->kode]));

        // 3. Success page shows big code
        $this->get(route('registrations.success', ['kode' => $registration->kode]))
            ->assertOk()
            ->assertSee($registration->kode)
            ->assertSee('Salin Kode');

        // 4. Status check works with normalized phone
        $this->get(route('status.index', ['kode' => $registration->kode, 'whatsapp' => '081234567890']))
            ->assertOk()
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('Lalu Rizky');

        // 5. Guest & non-admin user cannot access admin routes or payment proof
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.registrations.proof', $registration))->assertRedirect(route('login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)->get(route('admin.dashboard'))->assertForbidden();

        // 6. Admin verifies registration
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->post(route('admin.registrations.verify', $registration))
            ->assertRedirect();

        $this->get(route('status.index', ['kode' => $registration->kode, 'whatsapp' => '081234567890']))
            ->assertOk()
            ->assertSee('Terverifikasi');

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Lalu Rizky');
    }
}
