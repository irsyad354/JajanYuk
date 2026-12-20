<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class TempatMakan extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_TERBIT = 'terbit';

    public const STATUS_DITOLAK = 'ditolak';

    public const DEFAULT_FOTO_URL = 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80';

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'tempat_makan';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nama',
        'slug',
        'deskripsi',
        'alamat',
        'google_maps_url',
        'status_publikasi',
        'alasan_penolakan',
    ];

    /**
     * Pemilik tempat makan (User dengan role pemilik_toko).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Seluruh menu yang dimiliki tempat makan ini.
     */
    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class, 'tempat_makan_id');
    }

    /**
     * Jadwal jam operasional tempat makan.
     */
    public function jamBuka(): HasMany
    {
        return $this->hasMany(JamBuka::class, 'tempat_makan_id');
    }

    /**
     * Galeri foto tempat makan.
     */
    public function fotoTempat(): HasMany
    {
        return $this->hasMany(FotoTempat::class, 'tempat_makan_id');
    }

    /**
     * Foto utama tempat makan.
     */
    public function fotoUtama(): HasOne
    {
        return $this->hasOne(FotoTempat::class, 'tempat_makan_id')->where('is_utama', true);
    }

    /**
     * Riwayat pengajuan verifikasi tempat makan.
     */
    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'tempat_makan_id');
    }

    /**
     * Status apakah tempat makan sudah diterbitkan secara publik.
     */
    public function isTerbit(): bool
    {
        return $this->status_publikasi === self::STATUS_TERBIT;
    }

    /**
     * Status apakah tempat makan masih berupa draft.
     */
    public function isDraft(): bool
    {
        return $this->status_publikasi === self::STATUS_DRAFT;
    }

    /**
     * Status apakah tempat makan sedang menunggu verifikasi admin.
     */
    public function isMenungguVerifikasi(): bool
    {
        return $this->status_publikasi === self::STATUS_MENUNGGU_VERIFIKASI;
    }

    /**
     * Status apakah pengajuan tempat makan ditolak admin.
     */
    public function isDitolak(): bool
    {
        return $this->status_publikasi === self::STATUS_DITOLAK;
    }

    /**
     * Label status publikasi yang ramah pengguna.
     */
    public function statusLabel(): string
    {
        return match ($this->status_publikasi) {
            self::STATUS_TERBIT => 'Terbit (Publik)',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi Admin',
            self::STATUS_DITOLAK => 'Ditolak',
            default => 'Draft',
        };
    }

    /**
     * URL foto utama atau foto pertama tempat makan (dengan fallback default).
     */
    public function fotoUtamaUrl(): string
    {
        $foto = $this->fotoUtama;

        if (! $foto && $this->relationLoaded('fotoTempat')) {
            $foto = $this->fotoTempat->first();
        }

        return $foto ? $foto->url : self::DEFAULT_FOTO_URL;
    }

    /**
     * Membuat slug unik dari nama tempat makan.
     */
    public static function generateUniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($nama);
        if ($baseSlug === '') {
            $baseSlug = 'tempat-makan';
        }

        $baseSlug = Str::limit($baseSlug, 160, '');
        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
