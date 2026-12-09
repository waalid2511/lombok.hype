<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventMatch;
use App\Models\Registration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BracketService
{
    /**
     * Generate a single-elimination bracket for all verified participants of an event.
     *
     * @return Collection<int, EventMatch>
     *
     * @throws ValidationException
     */
    public function generateSingleElimination(Event $event, string $order = 'acak'): Collection
    {
        return DB::transaction(function () use ($event, $order): Collection {
            $query = Registration::query()
                ->where('event_id', $event->id)
                ->where('status', Registration::STATUS_TERVERIFIKASI);

            $participants = $order === 'urut'
                ? $query->orderBy('id')->get()
                : $query->inRandomOrder()->get();

            $count = $participants->count();
            if ($count < 2) {
                throw ValidationException::withMessages([
                    'bagan' => 'Minimal harus ada 2 tim atau peserta terverifikasi untuk membuat bagan.',
                ]);
            }

            $event->matches()->delete();

            $rounds = (int) ceil(log($count, 2));
            $bracketSize = 1 << $rounds; // 2^rounds

            /** @var array<int, array<int, EventMatch>> $matchesByRound */
            $matchesByRound = [];

            // Create rounds from Final down to Round 1 so next_match_id can be linked directly.
            for ($round = $rounds; $round >= 1; $round--) {
                $matchCount = 1 << ($rounds - $round);
                $roundLabel = $this->roundLabel($round, $rounds);
                $matchesByRound[$round] = [];

                for ($pos = 1; $pos <= $matchCount; $pos++) {
                    $nextMatchId = null;
                    $nextSlot = null;

                    if ($round < $rounds) {
                        $parentIndex = (int) ceil($pos / 2);
                        $nextMatchId = $matchesByRound[$round + 1][$parentIndex]->id;
                        $nextSlot = ($pos % 2 === 1) ? 'a' : 'b';
                    }

                    $matchesByRound[$round][$pos] = EventMatch::create([
                        'event_id' => $event->id,
                        'babak' => $round,
                        'nama_babak' => $roundLabel,
                        'urutan' => $pos,
                        'next_match_id' => $nextMatchId,
                        'next_match_slot' => $nextSlot,
                        'status' => 'menunggu',
                    ]);
                }
            }

            // Build standard seed pairs with byes placed so top seeds meet byes cleanly.
            $firstRoundMatchCount = $bracketSize / 2;
            $byeCount = $bracketSize - $count;
            $seedQueue = $participants->values();
            $cursor = 0;

            for ($pos = 1; $pos <= $firstRoundMatchCount; $pos++) {
                $match = $matchesByRound[1][$pos];
                $teamA = $seedQueue->get($cursor++);

                if ($pos <= $byeCount) {
                    $match->update([
                        'registration_a_id' => $teamA?->id,
                        'registration_b_id' => null,
                        'winner_registration_id' => $teamA?->id,
                        'is_bye' => true,
                        'status' => 'selesai',
                    ]);

                    if ($teamA && $match->next_match_id) {
                        $this->placeWinnerInNextMatch($match, $teamA->id);
                    }
                } else {
                    $teamB = $seedQueue->get($cursor++);
                    $match->update([
                        'registration_a_id' => $teamA?->id,
                        'registration_b_id' => $teamB?->id,
                        'is_bye' => false,
                        'status' => 'menunggu',
                    ]);
                }
            }

            if (! $event->pakai_bagan) {
                $event->update(['pakai_bagan' => true]);
            }

            return $event->matches()->with(['registrationA', 'registrationB', 'winner'])->get();
        });
    }

    /**
     * Save match score and automatically advance winner to next round.
     *
     * @throws ValidationException
     */
    public function recordResult(EventMatch $match, int $skorA, int $skorB, ?int $explicitWinnerId = null): EventMatch
    {
        return DB::transaction(function () use ($match, $skorA, $skorB, $explicitWinnerId): EventMatch {
            $lockedMatch = EventMatch::query()->whereKey($match->id)->lockForUpdate()->firstOrFail();

            if ($lockedMatch->is_bye) {
                throw ValidationException::withMessages([
                    'skor' => 'Pertandingan bye sudah otomatis dimenangkan.',
                ]);
            }

            if (! $lockedMatch->registration_a_id || ! $lockedMatch->registration_b_id) {
                throw ValidationException::withMessages([
                    'skor' => 'Kedua peserta pada pertandingan ini belum terisi.',
                ]);
            }

            if ($skorA === $skorB && ! $explicitWinnerId) {
                throw ValidationException::withMessages([
                    'skor' => 'Skor seri tidak diperbolehkan pada sistem gugur. Masukkan skor pemenang.',
                ]);
            }

            $winnerId = $explicitWinnerId ?: ($skorA > $skorB
                ? $lockedMatch->registration_a_id
                : $lockedMatch->registration_b_id);

            if (! in_array($winnerId, [$lockedMatch->registration_a_id, $lockedMatch->registration_b_id], true)) {
                throw ValidationException::withMessages([
                    'winner_registration_id' => 'Pemenang harus salah satu peserta dari pertandingan ini.',
                ]);
            }

            $lockedMatch->update([
                'skor_a' => $skorA,
                'skor_b' => $skorB,
                'winner_registration_id' => $winnerId,
                'status' => 'selesai',
            ]);

            if ($lockedMatch->next_match_id) {
                $this->placeWinnerInNextMatch($lockedMatch, $winnerId);
            }

            return $lockedMatch->fresh(['registrationA', 'registrationB', 'winner', 'nextMatch']);
        });
    }

    private function placeWinnerInNextMatch(EventMatch $match, int $winnerId): void
    {
        $nextMatch = EventMatch::query()->whereKey($match->next_match_id)->lockForUpdate()->first();
        if (! $nextMatch) {
            return;
        }

        $slotColumn = $match->next_match_slot === 'b' ? 'registration_b_id' : 'registration_a_id';
        $previousSlotId = $nextMatch->{$slotColumn};

        $updates = [$slotColumn => $winnerId];

        // If participant in next match changed after score edit, reset downstream winner on next match.
        if ($previousSlotId && $previousSlotId !== $winnerId && $nextMatch->winner_registration_id === $previousSlotId) {
            $updates['winner_registration_id'] = null;
            $updates['skor_a'] = null;
            $updates['skor_b'] = null;
            $updates['status'] = 'menunggu';
        }

        $nextMatch->update($updates);
    }

    private function roundLabel(int $round, int $totalRounds): string
    {
        $teamsInRound = 1 << ($totalRounds - $round + 1);

        return match ($teamsInRound) {
            2 => 'Final',
            4 => 'Semifinal',
            8 => 'Perempat Final',
            default => "{$teamsInRound} Besar",
        };
    }
}
