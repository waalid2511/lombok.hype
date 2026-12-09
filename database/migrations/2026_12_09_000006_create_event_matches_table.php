<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->unsignedTinyInteger('babak');
            $table->string('nama_babak', 60);
            $table->unsignedInteger('urutan');
            $table->foreignId('registration_a_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->foreignId('registration_b_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->unsignedInteger('skor_a')->nullable();
            $table->unsignedInteger('skor_b')->nullable();
            $table->foreignId('winner_registration_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->foreignId('next_match_id')->nullable()->constrained('event_matches')->nullOnDelete();
            $table->string('next_match_slot', 1)->nullable(); // 'a' or 'b'
            $table->dateTime('jadwal')->nullable();
            $table->boolean('is_bye')->default(false);
            $table->string('status', 20)->default('menunggu'); // menunggu, berlangsung, selesai
            $table->timestamps();

            $table->index(['event_id', 'babak', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_matches');
    }
};
