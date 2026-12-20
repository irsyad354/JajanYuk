<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'menu';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tempat_makan_id',
        'kategori_id',
        'nama_menu',
        'harga',
        'deskripsi',
        'foto',
        'is_tersedia',
    ];

    /**
     * Tipe casting atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'is_tersedia' => 'boolean',
        ];
    }

    /**
     * Tempat makan penyedia menu ini.
     */
    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    /**
     * Kategori makanan dari menu ini.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Rating yang diterima untuk menu ini.
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'menu_id');
    }

    /**
     * Rata-rata rating untuk menu ini (1.0 - 5.0).
     */
    public function averageRating(): float
    {
        if ($this->relationLoaded('ratings')) {
            return (float) round($this->ratings->avg('rating') ?? 0, 1);
        }

        return (float) round($this->ratings()->avg('rating') ?? 0, 1);
    }

    /**
     * Jumlah total rating yang diterima menu ini.
     */
    public function ratingCount(): int
    {
        if ($this->relationLoaded('ratings')) {
            return $this->ratings->count();
        }

        return $this->ratings()->count();
    }

    /**
     * Mengambil rating yang diberikan oleh customer tertentu pada menu ini.
     */
    public function ratingByUser(?int $userId): ?Rating
    {
        if ($userId === null) {
            return null;
        }

        if ($this->relationLoaded('ratings')) {
            return $this->ratings->firstWhere('user_id', $userId);
        }

        return $this->ratings()->where('user_id', $userId)->first();
    }

    /**
     * Menghasilkan URL foto menu baik dari tautan eksternal maupun penyimpanan lokal.
     */
    public function fotoUrl(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        if (str_starts_with($this->foto, 'storage/')) {
            return asset($this->foto);
        }

        return asset('storage/'.ltrim($this->foto, '/'));
    }
}
