<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FotoTempat extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'foto_tempat';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tempat_makan_id',
        'foto_path',
        'caption',
        'is_utama',
    ];

    /**
     * Tipe casting atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_utama' => 'boolean',
        ];
    }

    /**
     * Tempat makan pemilik foto ini.
     */
    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    /**
     * URL publik yang aman untuk ditampilkan di elemen <img>.
     */
    public function getUrlAttribute(): string
    {
        $path = (string) $this->foto_path;

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, '/storage/')) {
            return asset(ltrim($path, '/'));
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * Cek apakah foto disimpan sebagai file lokal di storage aplikasi.
     */
    public function isLocalFile(): bool
    {
        return ! Str::startsWith((string) $this->foto_path, ['http://', 'https://']);
    }

    /**
     * Path relatif di dalam disk `public` untuk operasi penghapusan file.
     */
    public function storageDiskPath(): string
    {
        $path = ltrim((string) $this->foto_path, '/');

        if (Str::startsWith($path, 'storage/')) {
            return Str::after($path, 'storage/');
        }

        return $path;
    }
}
