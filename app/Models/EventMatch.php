<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventMatch extends Model
{
    use HasFactory;

    protected $table = 'event_matches';

    protected $fillable = [
        'event_id',
        'babak',
        'nama_babak',
        'urutan',
        'registration_a_id',
        'registration_b_id',
        'skor_a',
        'skor_b',
        'winner_registration_id',
        'next_match_id',
        'next_match_slot',
        'jadwal',
        'is_bye',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'babak' => 'integer',
            'urutan' => 'integer',
            'skor_a' => 'integer',
            'skor_b' => 'integer',
            'jadwal' => 'datetime',
            'is_bye' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function registrationA(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_a_id');
    }

    public function registrationB(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_b_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'winner_registration_id');
    }

    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(EventMatch::class, 'next_match_id');
    }
}
