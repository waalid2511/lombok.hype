<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('registrations')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('nama');
            $table->string('id_game', 80)->nullable();
            $table->string('nickname', 80)->nullable();
            $table->string('peran', 20)->default('anggota'); // ketua, anggota, cadangan
            $table->timestamps();

            $table->index(['event_id', 'id_game']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_members');
    }
};
