<?php

namespace App\Console\Commands;

use App\Models\TempatMakan;
use App\Support\Kampus;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Mengisi titik peta dari tautan Google Maps yang sudah tersimpan.
 * Tautan pendek (maps.app.goo.gl) dialihkan ke alamat panjang yang memuat koordinatnya.
 */
class AmbilTitikPeta extends Command
{
    protected $signature = 'tempat:ambil-titik {--ulang : Ambil lagi walau titiknya sudah ada}';

    protected $description = 'Isi titik peta tempat makan dari tautan Google Maps-nya';

    /** Titik yang lebih jauh dari ini hampir pasti salah baca. */
    private const JARAK_WAJAR_KM = 15;

    public function handle(): int
    {
        $daftar = TempatMakan::whereNotNull('google_maps_url')
            ->when(! $this->option('ulang'), fn ($q) => $q->whereNull('latitude'))
            ->orderBy('nama')->get();
        $gagal = [];
        $terisi = 0;

        foreach ($daftar as $tempat) {
            $titik = $this->cari($tempat->google_maps_url);

            if (! $titik || Kampus::jarakKm(...$titik) > self::JARAK_WAJAR_KM) {
                $gagal[] = $tempat;

                continue;
            }

            $this->simpan($tempat, $titik);
            $terisi++;
        }

        $belum = [];
        if ($gagal && $this->input->isInteractive()) {
            $this->warn(count($gagal).' tautan tidak memuat titik, jadi perlu disalin dari Google Maps.');
            $this->line('Buka tautannya, klik kanan tepat di pin, klik angka paling atas, lalu tempel di sini.');
        }
        foreach ($gagal as $tempat) {
            $titik = $this->tanyaTitik($tempat);
            if ($titik) {
                $this->simpan($tempat, $titik);
                $terisi++;
            } else {
                $belum[] = $tempat->nama;
            }
        }

        $this->info($terisi.' dari '.$daftar->count().' titik terisi.');
        if ($belum) {
            $this->warn('Belum terisi: '.implode(', ', $belum).'. Jalankan perintah ini lagi untuk mengisinya.');
        }

        return self::SUCCESS;
    }

    /** @param array{0: float, 1: float} $titik */
    private function simpan(TempatMakan $tempat, array $titik): void
    {
        $tempat->update(['latitude' => $titik[0], 'longitude' => $titik[1]]);
        $this->line($tempat->nama.': '.jarak_label(Kampus::jarakKm(...$titik)).' dari UMS');
    }

    /** @return array{0: float, 1: float}|null */
    private function tanyaTitik(TempatMakan $tempat): ?array
    {
        if (! $this->input->isInteractive()) {
            return null;
        }

        $this->newLine();
        $this->line($tempat->nama);
        $this->line($tempat->google_maps_url);

        while ($isi = trim((string) $this->ask('Titik (Enter untuk lewati)'))) {
            if (! preg_match('/^\(?(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)\)?$/', $isi, $m)) {
                $this->error('Bentuknya harus seperti -7.5578, 110.7717');
            } elseif (Kampus::jarakKm((float) $m[1], (float) $m[2]) > self::JARAK_WAJAR_KM) {
                $this->error('Titik itu terlalu jauh dari UMS. Periksa lagi angkanya.');
            } else {
                return [(float) $m[1], (float) $m[2]];
            }
        }

        return null;
    }

    /** @return array{0: float, 1: float}|null */
    private function cari(string $url): ?array
    {
        for ($langkah = 0; $langkah < 6; $langkah++) {
            if ($titik = self::bacaKoordinat($url)) {
                return $titik;
            }
            // Hanya mengikuti alamat Google, tidak ke situs lain.
            if (! preg_match('#^https://([a-z0-9-]+\.)*(google\.[a-z.]+|goo\.gl)/#i', $url)) {
                return null;
            }

            try {
                $lanjut = Http::withoutRedirecting()->timeout(15)->get($url)->header('Location');
            } catch (ConnectionException) {
                return null;
            }
            if (! $lanjut) {
                return null;
            }
            $url = str_starts_with($lanjut, '/') ? 'https://www.google.com'.$lanjut : $lanjut;
        }

        return null;
    }

    /** @return array{0: float, 1: float}|null */
    public static function bacaKoordinat(string $url): ?array
    {
        $url = urldecode($url);
        // Urutan penting: !3d!4d adalah pin tempatnya, sedangkan @ hanya titik tengah layar.
        foreach (['/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', '/[?&](?:q|query|ll|destination)=(-?\d+\.\d+),\s*(-?\d+\.\d+)/', '#/search/(-?\d+\.\d+),\s*\+?(-?\d+\.\d+)#', '/@(-?\d+\.\d+),(-?\d+\.\d+)/'] as $pola) {
            if (preg_match($pola, $url, $m)) {
                return [(float) $m[1], (float) $m[2]];
            }
        }

        return null;
    }
}
