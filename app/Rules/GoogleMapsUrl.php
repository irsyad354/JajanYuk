<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GoogleMapsUrl implements ValidationRule
{
    /**
     * Validasi bahwa tautan mengarah ke domain Google Maps yang sah.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value)) {
            $fail('Tautan Google Maps tidak valid.');

            return;
        }

        $parsed = parse_url(trim($value));

        if (! is_array($parsed) || empty($parsed['scheme']) || empty($parsed['host'])) {
            $fail('Tautan Google Maps harus berupa URL lengkap (diawali https://).');

            return;
        }

        $scheme = strtolower($parsed['scheme']);
        $host = strtolower($parsed['host']);
        $path = strtolower($parsed['path'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true)) {
            $fail('Tautan Google Maps harus menggunakan protokol http atau https.');

            return;
        }

        if ($host === 'maps.app.goo.gl') {
            return;
        }

        if ($host === 'goo.gl' && str_starts_with($path, '/maps')) {
            return;
        }

        if (preg_match('/^maps\.google\.[a-z.]{2,}$/', $host) === 1) {
            return;
        }

        if (preg_match('/^(www\.)?google\.[a-z.]{2,}$/', $host) === 1 && str_starts_with($path, '/maps')) {
            return;
        }

        $fail('Tautan Google Maps harus berasal dari Google Maps (contoh: https://maps.google.com/... atau https://maps.app.goo.gl/...).');
    }
}
