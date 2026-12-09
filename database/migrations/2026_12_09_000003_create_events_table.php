<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->nullable()->constrained('organizers')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('judul');
            $table->string('kategori', 40)->index(); // Esports, Olahraga, Komunitas, Lainnya
            $table->text('deskripsi');
            $table->text('aturan')->nullable();
            $table->text('hadiah')->nullable();
            $table->string('poster_path')->nullable();
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_selesai');
            $table->dateTime('tenggat_pendaftaran');
            $table->string('lokasi')->nullable();
            $table->boolean('is_online')->default(false);
            $table->string('tautan_online')->nullable();
            $table->string('tipe_pendaftaran', 20)->default('tim'); // tim, perorangan
            $table->unsignedTinyInteger('min_anggota')->default(1);
            $table->unsignedTinyInteger('max_anggota')->default(1);
            $table->unsignedTinyInteger('max_cadangan')->default(0);
            $table->unsignedInteger('kuota');
            $table->unsignedInteger('biaya')->default(0);
            $table->text('instruksi_pembayaran')->nullable();
            $table->string('qris_path')->nullable();
            $table->string('kontak_panitia')->nullable();
            $table->boolean('pakai_bagan')->default(false);
            $table->string('status_pengajuan', 30)->default('menunggu_tinjauan')->index(); // menunggu_tinjauan, disetujui, ditolak
            $table->text('alasan_ditolak')->nullable();
            $table->boolean('pendaftaran_dibuka_manual')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
