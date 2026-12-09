<?php

namespace App\Models;

use App\Services\QuotaService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Esports',
        'Olahraga',
        'Komunitas',
        'Lainnya',
    ];

    public const APPROVAL_PENDING = 'menunggu_tinjauan';

    public const APPROVAL_APPROVED = 'disetujui';

    public const APPROVAL_REJECTED = 'ditolak';

    public const TYPE_TEAM = 'tim';

    public const TYPE_INDIVIDUAL = 'perorangan';

    protected $fillable = [
        'organizer_id',
        'slug',
        'judul',
        'kategori',
        'deskripsi',
        'aturan',
        'hadiah',
        'poster_path',
        'tanggal_mulai',
        'tanggal_selesai',
        'tenggat_pendaftaran',
        'lokasi',
        'is_online',
        'tautan_online',
        'tipe_pendaftaran',
        'min_anggota',
        'max_anggota',
        'max_cadangan',
        'kuota',
        'biaya',
        'instruksi_pembayaran',
        'qris_path',
        'kontak_panitia',
        'pakai_bagan',
        'status_pengajuan',
        'alasan_ditolak',
        'pendaftaran_dibuka_manual',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'tenggat_pendaftaran' => 'datetime',
            'is_online' => 'boolean',
            'pakai_bagan' => 'boolean',
            'pendaftaran_dibuka_manual' => 'boolean',
            'kuota' => 'integer',
            'biaya' => 'integer',
            'min_anggota' => 'integer',
            'max_anggota' => 'integer',
            'max_cadangan' => 'integer',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(EventMatch::class)->orderBy('babak')->orderBy('urutan');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class)->orderByDesc('is_pinned')->latest();
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status_pengajuan', self::APPROVAL_APPROVED);
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function occupiedSlotsCount(): int
    {
        return app(QuotaService::class)->occupiedSlotsCount($this);
    }

    public function remainingSlots(): int
    {
        return max(0, $this->kuota - $this->occupiedSlotsCount());
    }

    public function displayStatusKey(): string
    {
        $now = now();

        if ($this->tanggal_selesai && $now->greaterThan($this->tanggal_selesai)) {
            return 'selesai';
        }

        if ($this->tanggal_mulai && $this->tanggal_selesai && $now->betweenIncluded($this->tanggal_mulai, $this->tanggal_selesai)) {
            return 'sedang_berlangsung';
        }

        if (! $this->pendaftaran_dibuka_manual || ($this->tenggat_pendaftaran && $now->greaterThan($this->tenggat_pendaftaran))) {
            return 'pendaftaran_ditutup';
        }

        if ($this->remainingSlots() <= 0) {
            return 'pendaftaran_penuh';
        }

        return 'pendaftaran_dibuka';
    }

    /**
     * @return array{key: string, label: string, badge_class: string, sort_order: int}
     */
    public function statusMeta(): array
    {
        return match ($this->displayStatusKey()) {
            'pendaftaran_dibuka' => [
                'key' => 'pendaftaran_dibuka',
                'label' => 'Pendaftaran Dibuka',
                'badge_class' => 'bg-emerald-100 text-emerald-900 border-emerald-300 dark:bg-emerald-900/60 dark:text-emerald-100 dark:border-emerald-700',
                'sort_order' => 1,
            ],
            'sedang_berlangsung' => [
                'key' => 'sedang_berlangsung',
                'label' => 'Sedang Berlangsung',
                'badge_class' => 'bg-sky-100 text-sky-900 border-sky-300 dark:bg-sky-900/60 dark:text-sky-100 dark:border-sky-700',
                'sort_order' => 2,
            ],
            'pendaftaran_penuh' => [
                'key' => 'pendaftaran_penuh',
                'label' => 'Pendaftaran Penuh',
                'badge_class' => 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-900/60 dark:text-amber-100 dark:border-amber-700',
                'sort_order' => 3,
            ],
            'pendaftaran_ditutup' => [
                'key' => 'pendaftaran_ditutup',
                'label' => 'Pendaftaran Ditutup',
                'badge_class' => 'bg-slate-200 text-slate-800 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-600',
                'sort_order' => 4,
            ],
            default => [
                'key' => 'selesai',
                'label' => 'Selesai',
                'badge_class' => 'bg-slate-200 text-slate-800 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-600',
                'sort_order' => 5,
            ],
        };
    }

    public function canRegister(): bool
    {
        return $this->status_pengajuan === self::APPROVAL_APPROVED
            && $this->displayStatusKey() === 'pendaftaran_dibuka';
    }

    public function isPaid(): bool
    {
        return $this->biaya > 0;
    }

    public function isTeamEvent(): bool
    {
        return $this->tipe_pendaftaran === self::TYPE_TEAM;
    }

    public function formattedFee(): string
    {
        if ($this->biaya <= 0) {
            return 'Gratis';
        }

        return 'Rp '.number_format($this->biaya, 0, ',', '.');
    }

    public function locationLabel(): string
    {
        if ($this->is_online) {
            return 'Online';
        }

        return $this->lokasi ?: 'Lokasi menyusul';
    }

    public function posterUrl(): string
    {
        if (! $this->poster_path) {
            return asset('images/default-event-poster.svg');
        }

        if (str_starts_with($this->poster_path, 'images/')) {
            return asset($this->poster_path);
        }

        return route('media.show', ['folder' => 'posters', 'filename' => basename($this->poster_path)]);
    }

    public function qrisUrl(): ?string
    {
        if (! $this->qris_path) {
            return null;
        }

        if (str_starts_with($this->qris_path, 'images/')) {
            return asset($this->qris_path);
        }

        return route('media.show', ['folder' => 'qris', 'filename' => basename($this->qris_path)]);
    }
}
