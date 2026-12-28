<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama', 'slug', 'deskripsi', 'icon'];

    /** Gambar piring yang tersedia di public/images/piring. */
    public const GAMBAR = [
        'nasi' => 'Nasi dan lauk', 'mie' => 'Mie', 'ayam' => 'Ayam', 'soto' => 'Soto dan bakso',
        'sate' => 'Sate', 'seafood' => 'Ikan dan seafood', 'camilan' => 'Gorengan', 'minuman' => 'Minuman',
    ];

    public function getGambarAttribute(): string
    {
        return self::urlPiring($this->icon);
    }

    public static function urlPiring(?string $icon): string
    {
        return asset('images/piring/'.(array_key_exists((string) $icon, self::GAMBAR) ? $icon : 'nasi').'.svg');
    }

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class, 'kategori_id');
    }
}
