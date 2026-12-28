<?php

namespace App\Models;

use App\Support\JamOperasional;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JamBuka extends Model
{
    protected $table = 'jam_buka';

    protected $fillable = ['tempat_makan_id', 'hari', 'jam_buka', 'jam_tutup', 'tutup_seharian'];

    protected function casts(): array
    {
        return [
            'hari' => 'integer',
            'tutup_seharian' => 'boolean',
        ];
    }

    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    public function getNamaHariAttribute(): string
    {
        return JamOperasional::HARI[$this->hari] ?? '-';
    }

    public function getLengkapAttribute(): bool
    {
        return $this->tutup_seharian || filled($this->jam_buka);
    }

    public function getLabelAttribute(): string
    {
        if ($this->tutup_seharian) {
            return 'Tutup';
        }

        if (! $this->jam_buka) {
            return 'Belum diatur';
        }

        if (! $this->jam_tutup) {
            return JamOperasional::format($this->jam_buka).' sampai habis';
        }

        if (JamOperasional::format($this->jam_buka) === JamOperasional::format($this->jam_tutup)) {
            return 'Buka 24 jam';
        }

        return JamOperasional::format($this->jam_buka).' sampai '.JamOperasional::format($this->jam_tutup);
    }
}
