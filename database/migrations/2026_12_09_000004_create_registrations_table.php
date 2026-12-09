<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama_tim_atau_peserta');
            $table->string('nama_ketua')->nullable();
            $table->string('whatsapp', 30);
            $table->string('status', 30)->default('menunggu_verifikasi')->index(); // menunggu_pembayaran, menunggu_verifikasi, terverifikasi, ditolak
            $table->string('bukti_bayar_path')->nullable();
            $table->text('alasan_ditolak')->nullable();
            $table->dateTime('batas_waktu_bayar')->nullable();
            $table->dateTime('terverifikasi_pada')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
