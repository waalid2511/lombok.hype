<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_TERVERIFIKASI = 'terverifikasi';

    public const STATUS_DITOLAK = 'ditolak';

    protected $fillable = [
        'event_id',
        'kode',
        'nama_tim_atau_peserta',
        'nama_ketua',
        'whatsapp',
        'status',
        'bukti_bayar_path',
        'alasan_ditolak',
        'batas_waktu_bayar',
        'terverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'batas_waktu_bayar' => 'datetime',
            'terverifikasi_pada' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(RegistrationMember::class);
    }

    public static function generateUniqueCode(): string
    {
        do {
            $code = 'EVT-'.random_int(100000, 999999);
        } while (static::query()->where('kode', $code)->exists());

        return $code;
    }

    /**
     * @return array{label: string, badge_class: string, description: string}
     */
    public function statusMeta(): array
    {
        return match ($this->status) {
            self::STATUS_TERVERIFIKASI => [
                'label' => 'Terverifikasi',
                'badge_class' => 'bg-emerald-100 text-emerald-900 border-emerald-300 dark:bg-emerald-900/60 dark:text-emerald-100 dark:border-emerald-700',
                'description' => 'Pendaftaran Anda sudah disetujui panitia dan slot Anda aman.',
            ],
            self::STATUS_MENUNGGU_PEMBAYARAN => [
                'label' => 'Menunggu Pembayaran',
                'badge_class' => 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-900/60 dark:text-amber-100 dark:border-amber-700',
                'description' => 'Segera lakukan pembayaran dan kirim bukti agar pendaftaran Anda bisa diverifikasi.',
            ],
            self::STATUS_DITOLAK => [
                'label' => 'Ditolak',
                'badge_class' => 'bg-rose-100 text-rose-900 border-rose-300 dark:bg-rose-900/60 dark:text-rose-100 dark:border-rose-700',
                'description' => $this->alasan_ditolak
                    ? 'Alasan: '.$this->alasan_ditolak
                    : 'Pendaftaran ditolak oleh panitia. Silakan hubungi panitia untuk info lebih lanjut.',
            ],
            default => [
                'label' => 'Menunggu Verifikasi',
                'badge_class' => 'bg-sky-100 text-sky-900 border-sky-300 dark:bg-sky-900/60 dark:text-sky-100 dark:border-sky-700',
                'description' => 'Data dan bukti Anda sudah kami terima dan sedang diperiksa oleh panitia.',
            ],
        };
    }
}
