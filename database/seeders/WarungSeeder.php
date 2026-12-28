<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

/**
 * 15 tempat makan dari daftar kelompok ditambah outlet kedua ABB. Menu diketik dari foto papan menu,
 * alamat dan jam buka dikumpulkan dari internet pada 26 Desember 2026.
 * Foto disalin dari database/seeders/foto ke penyimpanan publik.
 * Aman dijalankan ulang: tempat yang sudah ada hanya dilengkapi bagian kosongnya.
 */
class WarungSeeder extends Seeder
{
    /** Dua tempat ini dipegang akun pemilik@jajanyuk.test, ABB 1 dan 2 oleh pemilik3, sisanya satu akun per tempat. */
    private const PEMILIK_CONTOH = ['Mas Itong', 'Flavfour'];

    /** Nama sementara dari versi sebelumnya, diganti dengan nama di Google Maps. */
    private const NAMA_LAMA = [
        'Soto Seger Barokah Hj. Hesti (SSB)' => 'Spesial Soto Boyolali (SSB) Hj. Hesti',
        'Flavour' => 'Flavfour',
        'ABB' => 'ABB 1 Garuda Mas',
        'Tempat makan nomor 4 (nama belum diisi)' => 'Lightspace Coffee & Eatery',
    ];

    /** Dari Google Maps dan halaman resmi tempatnya, kuncinya nama tempat di data(). */
    private const ALAMAT = [
        'Spesial Soto Boyolali (SSB) Hj. Hesti' => 'Jl. Adi Sucipto No.48, Blulukan, Colomadu, Karanganyar 57174',
        'Mas Itong' => 'Jl. Menco Raya No.23B, Nilagraha, Gonilan, Kartasura, Sukoharjo 57169',
        'Flavfour' => 'Jl. Al Kautsar No.72E, Mendungan, Pabelan, Kartasura, Sukoharjo 57169',
        'Lightspace Coffee & Eatery' => 'Jl. Al Ikhlas, Mendungan, Pabelan, Kartasura, Sukoharjo 57145',
        'ABB 1 Garuda Mas' => 'Jl. Garuda Mas No.14, Nilasari, Gonilan, Kartasura, Sukoharjo 57169',
        'Mie Ayam Roman' => 'Lemusir, Pabelan, Kartasura, Sukoharjo 57169',
        'Warung Jepun' => 'Jl. Blewah Raya I, Karangasem, Laweyan, Surakarta 57145',
        'Preksu Ayam Geprek dan Susu UMS' => 'Jl. Menco Raya, Nilasari, Gonilan, Kartasura, Sukoharjo 57169',
        'WM Pak Ndut Kare' => 'Geduren, Gonilan, Kartasura, Sukoharjo',
        'Namdwa Headquarters' => 'Jl. Duwet Raya, Mendungan, Pabelan, Kartasura, Sukoharjo 57169',
        'Mie Oilin' => 'Jl. Duwet 14 No.30, Karangasem, Laweyan, Surakarta 57145',
        'Captain Chicken' => 'Jl. Matoa Raya I, Pabelan, Kartasura, Sukoharjo',
        'Umayumcha UMS' => 'Jl. Duwet I, Karangasem, Laweyan, Surakarta 57145',
        'We Cook Noodle UMS' => 'Jl. Garuda Mas, Geduren, Gonilan, Kartasura, Sukoharjo 57169',
        'Mie Kalia UMS' => 'Jl. Al Kautsar RT 02 RW 03, Mendungan, Pabelan, Kartasura, Sukoharjo 57145',
        'ABB 2 Rajawali' => 'Jl. Rajawali Raya, Geduren, Gonilan, Kartasura, Sukoharjo 57169',
    ];

    /** Tempat yang tautan Maps-nya tidak memuat koordinat. */
    private const TITIK = [
        'Spesial Soto Boyolali (SSB) Hj. Hesti' => [-7.540083, 110.763389],
        'Mas Itong' => [-7.5540656, 110.7677416],
        'Lightspace Coffee & Eatery' => [-7.555145, 110.777065],
        'ABB 1 Garuda Mas' => [-7.5553407, 110.7696534],
        'Mie Ayam Roman' => [-7.5562875, 110.7612344],
        'Warung Jepun' => [-7.5491875, 110.7719375],
        'Mie Kalia UMS' => [-7.5554064, 110.7757733],
        'ABB 2 Rajawali' => [-7.549984, 110.763094],
        'Preksu Ayam Geprek dan Susu UMS' => self::PREKSU,
    ];

    /** Outlet yang dipilih kelompok. Tautan lamanya bisa mengarah ke outlet lain, jadi titik ini didahulukan. */
    private const PREKSU = [-7.5511323, 110.7671157];

    /** Dipakai hanya jika titik dari tautan Google Maps tidak bisa dibaca. Captain Chicken: perkiraan, di samping Mie Oilin. */
    private const TITIK_CADANGAN = [
        'Namdwa Headquarters' => [-7.5539277, 110.7770515],
        'Mie Oilin' => [-7.5502969, 110.7701194],
        'Captain Chicken' => [-7.5502, 110.7703],
        'Umayumcha UMS' => [-7.5523397, 110.7741822],
        'We Cook Noodle UMS' => [-7.54556, 110.77074],
    ];

    /** Jam untuk semua hari. 00:00 sampai 00:00 berarti 24 jam, tanpa jam tutup berarti sampai habis. */
    private const JAM = [
        'Spesial Soto Boyolali (SSB) Hj. Hesti' => ['06:00', '21:00'],
        'Mas Itong' => ['00:00', '00:00'],
        'Flavfour' => ['09:00', '21:00'],
        'Lightspace Coffee & Eatery' => ['09:00', '23:30'],
        'ABB 1 Garuda Mas' => ['11:15', '21:15'],
        'Mie Ayam Roman' => ['10:00', '20:00'],
        'Warung Jepun' => ['08:00', '21:00'],
        'Preksu Ayam Geprek dan Susu UMS' => ['09:00', '21:00'],
        'WM Pak Ndut Kare' => ['05:30', null],
        'Namdwa Headquarters' => ['10:00', '23:00'],
        'Mie Oilin' => ['11:00', '20:00'],
        'Captain Chicken' => ['10:00', '21:00'],
        'Umayumcha UMS' => ['08:00', '22:00'],
        'We Cook Noodle UMS' => ['10:00', '22:00'],
        'Mie Kalia UMS' => ['11:00', '20:00'],
        'ABB 2 Rajawali' => ['11:00', '22:00'],
    ];

    /** Jam keliru dari versi 26 Desember, diganti jika belum diubah orang. */
    private const JAM_LAMA = [
        'Mie Ayam Roman' => [null, null],
        'Warung Jepun' => ['08:00', '16:00'],
        'WM Pak Ndut Kare' => ['00:00', '00:00'],
        'Mie Kalia UMS' => ['10:30', '16:30'],
    ];

    /** Hari yang jamnya berbeda (0 = Senin, 6 = Minggu), null berarti tutup. */
    private const JAM_KHUSUS = [
        'ABB 1 Garuda Mas' => [2 => ['11:30', '21:15'], 4 => ['12:30', '21:15'], 5 => ['12:00', '21:15']],
        'ABB 2 Rajawali' => [4 => ['12:30', '22:00']],
    ];

    /** Tempat yang daftar menunya dilengkapi dari foto papan menu 27 Desember. */
    private const MENU_DILENGKAPI = ['Spesial Soto Boyolali (SSB) Hj. Hesti', 'Warung Jepun', 'Mie Kalia UMS', 'WM Pak Ndut Kare'];

    private const DESKRIPSI = [
        'Spesial Soto Boyolali (SSB) Hj. Hesti' => 'Harga belum termasuk pajak.',
        'Warung Jepun' => 'Harga minuman untuk ukuran kecil, tersedia juga ukuran jumbo.',
        'Lightspace Coffee & Eatery' => 'Harga dari aplikasi pesan antar, di tempat bisa berbeda.',
        'Umayumcha UMS' => 'Harga dari aplikasi pesan antar, di tempat bisa berbeda.',
    ];

    private const DESKRIPSI_LAMA = [
        'Warung kare di belakang kampus. Daftar menu lengkapnya belum ada di sini.',
        'Menu yang ada antara lain Kare Jumbo, Nasi Kare Biasa, dan Soto Ayam. Harga tiap menu belum tercatat di sini.',
        'Menu dan harga mengikuti ABB 1, di sini bisa berbeda.',
    ];

    /** Berkas di database/seeders/foto dan sumbernya jika diketahui. */
    private const FOTO = [
        'Spesial Soto Boyolali (SSB) Hj. Hesti' => ['ssb-hj-hesti.jpg', null],
        'Mas Itong' => ['mas-itong.jpg', null],
        'Lightspace Coffee & Eatery' => ['lightspace.jpg', null],
        'ABB 1 Garuda Mas' => ['abb-1-garuda-mas.jpg', null],
        'ABB 2 Rajawali' => ['abb-2-rajawali.jpg', null],
        'Mie Ayam Roman' => ['mie-ayam-roman.jpg', null],
        'Warung Jepun' => ['warung-jepun.jpg', null],
        'Preksu Ayam Geprek dan Susu UMS' => ['preksu.jpg', null],
        'WM Pak Ndut Kare' => ['wm-pak-ndut-kare.jpg', 'zezrav di Google Maps'],
        'Namdwa Headquarters' => ['namdwa-headquarters.jpg', null],
        'Mie Oilin' => ['mie-oilin.jpg', null],
        'Captain Chicken' => ['captain-chicken.jpg', '@cobacobiyuk di TikTok'],
        'Umayumcha UMS' => ['umayumcha.jpg', null],
        'We Cook Noodle UMS' => ['we-cook-noodle.jpg', null],
        'Mie Kalia UMS' => ['mie-kalia-ums.jpg', null],
    ];

    private const MENU_LAMA = ['WM Pak Ndut Kare' => 'Nasi Kare (mulai)'];

    public function run(): void
    {
        $kategori = Kategori::pluck('id', 'nama');
        $urut = 0;

        foreach ($this->data() as $d) {
            $contoh = in_array($d['nama'], self::PEMILIK_CONTOH, true);
            $email = $d['pemilik'] ?? ($contoh ? 'pemilik@jajanyuk.test' : 'pemilik'.(++$urut).'@jajanyuk.test');

            $tempat = TempatMakan::where('google_maps_url', $d['maps'])->first();
            if ($tempat) {
                $this->lengkapi($tempat, $d, $kategori);

                continue;
            }

            $pemilik = User::firstOrCreate(['email' => $email], [
                'name' => $contoh ? 'Pemilik Contoh' : 'Pemilik '.$d['nama'], 'password' => 'password', 'role' => 'pemilik_toko',
            ]);

            $tempat = TempatMakan::create([
                'user_id' => $pemilik->id,
                'nama' => $d['nama'],
                'google_maps_url' => $d['maps'],
                'status' => 'draft',
            ]);
            $this->lengkapi($tempat, $d, $kategori);
        }

        // Titik yang tepat diambil dari tautan Google Maps. Tanpa internet, pakai cadangan.
        if (! app()->runningUnitTests()) {
            Artisan::call('tempat:ambil-titik', ['--no-interaction' => true]);
        }
        foreach (self::TITIK_CADANGAN as $nama => [$lat, $lng]) {
            TempatMakan::where('nama', $nama)->whereNull('latitude')->update(['latitude' => $lat, 'longitude' => $lng]);
        }
    }

    /**
     * Hanya mengisi yang kosong, jadi perubahan dari pemilik atau admin tidak ditimpa.
     *
     * @param  array{nama: string, maps: string, pemilik?: string, menu: array<string, list<array{0: string, 1: int}>>}  $d
     * @param  Collection<string, int>  $kategori
     */
    private function lengkapi(TempatMakan $tempat, array $d, Collection $kategori): void
    {
        $nama = $d['nama'];

        if ((self::NAMA_LAMA[$tempat->nama] ?? null) === $nama) {
            User::where('name', 'Pemilik '.$tempat->nama)->update(['name' => 'Pemilik '.$nama]);
            $tempat->nama = $nama;
            $tempat->slug = TempatMakan::slugUnik($nama);
        }
        if (blank($tempat->alamat)) {
            $tempat->alamat = self::ALAMAT[$nama];
        }
        if (blank($tempat->deskripsi) || in_array($tempat->deskripsi, self::DESKRIPSI_LAMA, true)) {
            $tempat->deskripsi = self::DESKRIPSI[$nama] ?? null;
        }
        $salahOutlet = str_starts_with($nama, 'Preksu') && $tempat->punya_koordinat
            && hypot($tempat->latitude - self::PREKSU[0], $tempat->longitude - self::PREKSU[1]) > 0.0008;
        if (isset(self::TITIK[$nama]) && ($tempat->latitude === null || $salahOutlet)) {
            [$tempat->latitude, $tempat->longitude] = self::TITIK[$nama];
        }

        $jamKosong = $tempat->jamBuka()->where(fn ($q) => $q->whereNotNull('jam_buka')->orWhere('tutup_seharian', true))->doesntExist();
        foreach (range(0, 6) as $hari) {
            if ($jamKosong || $this->jamKeliru($tempat, $nama, $hari)) {
                $khusus = self::JAM_KHUSUS[$nama] ?? [];
                $jam = array_key_exists($hari, $khusus) ? $khusus[$hari] : self::JAM[$nama];
                $tempat->jamBuka()->updateOrCreate(['hari' => $hari], [
                    'jam_buka' => $jam[0] ?? null, 'jam_tutup' => $jam[1] ?? null, 'tutup_seharian' => $jam === null,
                ]);
            }
        }

        if ($tempat->menu()->doesntExist()) {
            foreach ($d['menu'] as $namaKategori => $daftar) {
                foreach ($daftar as [$menu, $harga]) {
                    $tempat->menu()->create(['kategori_id' => $kategori[$namaKategori], 'nama_menu' => $menu, 'harga' => $harga]);
                }
            }
            if ($tempat->status === 'draft') {
                $tempat->fill(['status' => 'terbit', 'diterbitkan_pada' => now()]);
            }
        }

        if (isset(self::MENU_LAMA[$nama])) {
            $tempat->menu()->where('nama_menu', self::MENU_LAMA[$nama])->get()->each->delete();
        }
        if (isset(self::FOTO[$nama])) {
            [$berkas, $kredit] = self::FOTO[$nama];
            $path = 'foto-tempat/'.$berkas;
            if ($tempat->fotoTempat()->where('jenis', 'tempat')->doesntExist()) {
                $tempat->fotoTempat()->create(['path' => $path, 'jenis' => 'tempat', 'kredit' => $kredit, 'urutan' => 1]);
            }
            if ($tempat->fotoTempat()->where('path', $path)->exists()) {
                Storage::disk('public')->put($path, file_get_contents(__DIR__.'/foto/'.$berkas));
            }
        }

        if (in_array($nama, self::MENU_DILENGKAPI, true)) {
            foreach ($d['menu'] as $namaKategori => $daftar) {
                foreach ($daftar as [$menu, $harga]) {
                    $tempat->menu()->firstOrCreate(['nama_menu' => $menu], ['kategori_id' => $kategori[$namaKategori], 'harga' => $harga]);
                }
            }
        }

        $tempat->save();
    }

    private function jamKeliru(TempatMakan $tempat, string $nama, int $hari): bool
    {
        if (! isset(self::JAM_LAMA[$nama])) {
            return false;
        }
        $j = $tempat->jamBuka()->where('hari', $hari)->first();
        $isi = $j ? [$j->jam_buka ? substr($j->jam_buka, 0, 5) : null, $j->jam_tutup ? substr($j->jam_tutup, 0, 5) : null] : null;

        return $isi === self::JAM_LAMA[$nama];
    }

    /** @return list<array{nama: string, maps: string, pemilik?: string, menu: array<string, list<array{0: string, 1: int}>>}> */
    private function data(): array
    {
        $maps = fn (string $kode) => 'https://maps.app.goo.gl/'.$kode;

        $menuAbb = [
            'Nasi' => [
                ['Nasi Ayam Bumbu Bebek', 10000], ['Nasi Ayam Bumbu Rendang', 10000], ['Nasi Ayam Kremes', 11000],
                ['Nasi Ayam Kremes Bumbu', 12000], ['Nasi Ayam Kremes Rendang', 12000], ['Nasi Ayam Goreng', 10000],
                ['Nasi Ayam Penyet', 10000], ['Nasi Ayam Bawang', 11000], ['Nasi Ayam Bawang Bumbu', 12000],
                ['Nasi Ayam Bawang Rendang', 12000], ['Nasi Ayam Sereh', 11000], ['Nasi Ayam Sereh Bumbu', 12000],
                ['Nasi Ayam Sereh Rendang', 12000], ['Nasi Ayam Crispy', 10000], ['Nasi Ayam Geprek', 10000],
                ['Nasi Ayam Crispy Bumbu', 12000], ['Nasi Ayam Crispy Rendang', 12000],
                ['Nasi Bebek Kremes', 25000], ['Nasi Bebek Bumbu', 25000], ['Nasi Bebek Rendang', 25000],
                ['Nasi Kulit Goreng', 12000], ['Nasi Kulit Bumbu', 12000], ['Nasi Kulit Rendang', 12000], ['Nasi Kulit Kremes', 10000],
                ['Nasi Lele Crispy', 10000], ['Nasi Lele Crispy Bumbu', 10000], ['Nasi Lele Crispy Rendang', 10000],
                ['Paket Jos Jis Ayam Goreng atau Penyet', 18000], ['Paket Jos Jis Ayam Bumbu Bebek', 18000],
                ['Paket Jos Jis Ayam Bumbu Rendang', 18000], ['Paket Jos Jis Ayam Kremes', 18000],
                ['Paket Jos Jis Ayam Kremes Bumbu', 19000], ['Paket Jos Jis Ayam Kremes Rendang', 19000],
                ['Paket Komplit Nasi Telur Bumbu dan Es Teh', 12000], ['Paket Komplit Nasi Lele Terbang Bumbu dan Es Teh', 12000],
            ],
        ];

        return [
            [
                'nama' => 'Spesial Soto Boyolali (SSB) Hj. Hesti',
                'maps' => $maps('PRYdrJTFVxbrEhU78?g_st=aw'),
                'menu' => [
                    'Soto dan Bakso' => [
                        ['Soto Ayam Kampung Besar', 10000], ['Soto Ayam Kampung Kecil', 9000], ['Soto Ayam Kampung Pisah', 12500],
                        ['Soto Ayam Kampung Bungkus', 12000], ['Soto Ayam Kampung Besar Kosongan', 9000], ['Soto Ayam Kampung Kecil Kosongan', 7000],
                        ['Soto Sapi Besar', 10000], ['Soto Sapi Kecil', 9000], ['Soto Sapi Pisah', 12500],
                        ['Soto Sapi Bungkus', 12000], ['Soto Sapi Besar Kosongan', 9000], ['Soto Sapi Kecil Kosongan', 7000],
                        ['Tengkleng', 45000],
                    ],
                    'Nasi' => [['Nasi Putih', 4000]],
                    'Camilan' => [
                        ['Tempe Mendoan', 2000], ['Tempe Kering', 1500], ['Tempe Segitiga', 1500], ['Tahu Goreng', 1500],
                        ['Tahu Isi', 2000], ['Tahu Lapis', 4000], ['Tahu Bakso', 4000], ['Bakwan', 2000], ['Perkedel', 2500],
                        ['Sosis Solo', 4000], ['Sosis Basah', 4000], ['Sosis Solo Frozen', 40000], ['Kerupuk Kaleng', 1000], ['Karak Plastik', 2000],
                    ],
                    'Sate' => [
                        ['Sate Ayam', 7000], ['Sate Ati Ampela', 6000], ['Sate Brutu', 7000], ['Sate Usus', 7000], ['Sate Kulit Ayam', 6000],
                        ['Sate Cingur', 8000], ['Sate Otak', 8000], ['Sate Paru', 8000], ['Sate Telur Puyuh', 5000],
                    ],
                    'Minuman' => [
                        ['Teh Manis Panas', 3500], ['Teh Tawar Panas', 2000], ['Teh Panas Gula Batu', 5500], ['Es Teh Manis', 4500], ['Es Teh Tawar', 2500],
                        ['Es Teh Gula Batu', 6000], ['Lemon Tea Panas', 4000], ['Es Lemon Tea', 5500], ['Jeruk Panas', 5000],
                        ['Jeruk Gula Batu Panas', 5000], ['Es Jeruk', 6000], ['Es Jeruk Gula Batu', 6000], ['Jahe Merah Panas', 5500], ['Kopi HNI Panas', 5500], ['Es Kopi HNI', 7500],
                        ['Iced Green Apple Tea', 8000], ['Air Es', 2000], ['Es Batu', 1500], ['Air Mineral', 4000],
                    ],
                ],
            ],
            [
                'nama' => 'Mas Itong',
                'maps' => $maps('wf7Dn4nCNM2diur77?g_st=aw'),
                'menu' => [
                    'Nasi' => [
                        ['Nasi Sayur', 7000], ['Nasi Sayur Plus', 8000], ['Nasi Sayur Spesial', 9000], ['Nasi Sayur Jumbo', 10000],
                        ['Nasi Putih', 4000], ['Nasi Sayur Bungkus (mulai)', 8000],
                    ],
                    'Ayam' => [['Ayam Goreng', 7000], ['Ayam Balado atau Bakar', 8000]],
                    'Seafood' => [['Lele Goreng', 7000], ['Patin Goreng', 8000], ['Bandeng', 7000], ['Pindang', 5000], ['Pindang Asam Manis', 6000]],
                    'Camilan' => [
                        ['Tempe atau Tahu Goreng', 1000], ['Mendoan atau Bakwan', 1000], ['Tahu Isi Sayur atau Krispi', 1500],
                        ['Tahu atau Tempe Bacem', 2000], ['Perkedel', 2000], ['Tahu Bakso', 3000], ['Aneka Tusukan', 3000],
                        ['Risol atau Risol Mayo', 3000], ['Telur Ceplok, Dadar, atau Balado', 5000], ['Telur Crispy', 6000],
                        ['Sate Ati', 5000], ['Rambak', 500], ['Kerupuk', 1000],
                    ],
                    'Minuman' => [['Air Es atau Es Batu', 2000], ['Jeruk Panas atau Es', 4000], ['Kampul Panas atau Es', 4000], ['Minuman Sachet', 5000], ['Dancow', 6000], ['Air Mineral 600 ml', 4000]],
                ],
            ],
            [
                'nama' => 'Flavfour',
                'maps' => $maps('t47j8AEpBxRw8PEB9?g_st=aw'),
                'menu' => [
                    'Ayam' => [
                        ['Paket Spicy A (Sayap)', 11000], ['Paket Spicy B (Paha Bawah)', 13000], ['Paket Spicy C (Paha Atas)', 17000],
                        ['Paket Spicy D (Dada)', 17000], ['Paket Spicy E (Boneless)', 18000],
                        ['Paket Nayaken A (Sayap)', 17000], ['Paket Nayaken B (Paha Bawah)', 19000], ['Paket Nayaken C (Paha Atas)', 22000],
                        ['Paket Nayaken D (Dada)', 22000], ['Paket Nayaken E (Boneless)', 23000],
                        ['Ayam Sayap', 9500], ['Ayam Paha Bawah', 10500], ['Ayam Paha Atas', 12500], ['Ayam Dada', 12500], ['Ayam Boneless', 16000],
                    ],
                    'Nasi' => [['Nasi', 3000]],
                    'Camilan' => [['Kentang', 10000], ['Saus', 2000]],
                    'Minuman' => [['Teh (Es atau Hangat)', 3000], ['Air Es', 2000], ['Pink Lava', 8000], ['Lychee Tea', 8000], ['Strawberry Milkshake', 8000], ['Strawberry Cheese Milkshake', 8000]],
                ],
            ],
            [
                // Nama belum ada di daftar kelompok, hanya tautan dan catatan "link menu".
                'nama' => 'Lightspace Coffee & Eatery',
                'maps' => $maps('1raFnPyAi2LbuuoQ7?g_st=aw'),
                'menu' => [
                    'Nasi' => [['Chicken Fried Rice', 31000], ['Egg Rice Bowl dan Ice Tea', 32000]],
                    'Ayam' => [
                        ['Chicken Rice Bowl BBQ', 28000], ['Chicken Chili Padi', 33000], ['Chicken Buttermilk', 33000],
                        ['Chicken Kaitoyaki', 27000], ['Chicken Katsu dan Ice Tea', 35000],
                    ],
                    'Camilan' => [
                        ['Mendoan', 15000], ['Dim Sum', 15000], ['French Fries', 15000], ['Onion Ring', 15000],
                        ['Light Palm Coffee dan French Fries', 30000], ['Beef Burger dan Caramel Latte', 45000],
                    ],
                    'Minuman' => [['Lychee Tea Large', 17000], ['Lemon Tea Large', 17000], ['Taro Small', 20000], ['Taro Large', 22000]],
                ],
            ],
            [
                'nama' => 'ABB 1 Garuda Mas',
                'maps' => $maps('6UXUnuA4z5ufNjkV7?g_st=aw'),
                'menu' => $menuAbb,
            ],
            [
                'nama' => 'Mie Ayam Roman',
                'maps' => $maps('Cza3oQRL6xeoJYo59?g_st=aw'),
                'menu' => [
                    'Mie' => [['Mie Ayam Biasa', 8000], ['Mie Ayam Jumbo', 11000]],
                    'Soto dan Bakso' => [['Bakso Biasa', 8000], ['Bakso Beranak', 11000], ['Miso Biasa', 11000], ['Miso Jumbo', 13000], ['Miso Beranak', 16000]],
                    'Camilan' => [['Kepala', 4000], ['Ceker', 1500]],
                    'Minuman' => [['Teh Panas atau Es', 3000], ['Teh Kampul Panas atau Es', 4000], ['Jeruk Panas atau Es', 4000], ['Coffeemix Panas atau Es', 4000], ['Susu Panas atau Es', 4000]],
                ],
            ],
            [
                'nama' => 'Warung Jepun',
                'maps' => $maps('uvHN1N5Vq1DHeWgS7'),
                'menu' => [
                    'Ayam' => [
                        ['Paket Ayam Goreng', 19000], ['Paket Ayam Bakar', 22000],
                        ['Ayam Goreng Dada atau Sayap', 11000], ['Ayam Goreng Paha Atas atau Paha Ceker', 12000],
                        ['Ayam Bakar Dada atau Sayap', 13000], ['Ayam Bakar Paha Atas atau Paha Ceker', 14500],
                        ['Kepala Goreng', 7000], ['Kepala Bakar', 8500], ['Ati Goreng', 7000], ['Ati Bakar', 8500],
                    ],
                    'Seafood' => [
                        ['Paket Lele Goreng', 17500], ['Paket Lele Bakar', 20000], ['Paket Nila Goreng', 24000], ['Paket Nila Bakar', 26500],
                        ['Lele Goreng', 9500], ['Lele Bakar', 11000], ['Nila Goreng', 16000], ['Nila Bakar', 17500],
                    ],
                    'Nasi' => [
                        ['Paket Kepala Goreng', 15000], ['Paket Kepala Bakar', 17500], ['Paket Ati Goreng', 15000], ['Paket Ati Bakar', 17500],
                        ['Paket Telur Goreng', 13000], ['Paket Telur Bakar', 15000],
                        ['Nasi Putih', 3000], ['Nasi Uduk', 5000], ['Nasi Teri Daun Jeruk', 6000],
                    ],
                    'Minuman' => [['Teh Tawar', 2000], ['Teh Manis', 3000], ['Jeruk', 4000], ['Teh Kampul', 4000], ['Es Kuwud', 5000], ['Air Putih', 2000],
                        ['Lemon Tea', 4000], ['Es Nata De Coco', 5000], ['Es Batu', 2000], ['Nutrisari', 4000], ['Lemon Tea Max Tea', 5000],
                        ['Kapal Api', 4000], ['Nescafe', 4000], ['Coffeemix', 4000], ['Cappuccino Indocafe', 5000],
                        ['Good Day', 4000], ['Good Day Cappuccino', 5000], ['Good Day Freeze', 5000], ['Good Day Duet', 5000], ['Good Day Latte', 5000],
                        ['Caffino', 4000], ['Caffino Bold', 5000], ['Caffino Barista', 5000], ['Caffino Ice', 5000],
                        ['White Koffie', 4000], ['White Koffie Tarik Malaka', 5000], ['ABC Kopi Klepon', 5000], ['Bendera Kental Manis', 4000],
                        ['Milo', 4000], ['Hilo', 4000], ['Ovaltine', 4000], ['Dancow', 7500], ['Tarikk', 5000], ['Chocolatos Drink', 5000], ['Drink Beng-Beng', 5000],
                    ],
                    'Camilan' => [
                        ['Telur Goreng', 5000], ['Telur Bakar', 6000], ['Tahu Goreng', 1500], ['Tahu Bakar', 2000], ['Tempe Goreng', 1500], ['Tempe Bakar', 2000],
                        ['Terong Panjang', 2000], ['Perkedel', 2500], ['Kerupuk', 1000], ['Cah Kangkung', 5000], ['Gudangan', 5000], ['Trancam', 5000],
                        ['Terong Premium', 2500], ['Kol Goreng', 2500], ['Mix Kol dan Terong', 3500], ['Extra Sambal', 3000], ['Extra Kremes', 3000], ['Extra Lalapan', 2000],
                    ],
                ],
            ],
            [
                'nama' => 'Preksu Ayam Geprek dan Susu UMS',
                'maps' => $maps('sGonxGVh8ZpjjQ9S9'),
                'menu' => [
                    'Ayam' => [
                        ['Paket Hemat Dada atau Paha Bawah Crispy (ayam dan nasi)', 10000], ['Paket Hemat Dada atau Paha Bawah Crispy dan Es Teh', 14000],
                        ['Paket Hemat Dada atau Paha Bawah Geprek (ayam dan nasi)', 11000], ['Paket Hemat Dada atau Paha Bawah Geprek dan Es Teh', 15000],
                        ['Paket Hemat Dada atau Paha Bawah Hot Spicy (ayam dan nasi)', 13000], ['Paket Hemat Dada atau Paha Bawah Hot Spicy dan Es Teh', 17000],
                        ['Paket Premium Dada atau Paha Atas Crispy (ayam dan nasi)', 12000], ['Paket Premium Dada atau Paha Atas Crispy dan Es Teh', 16000],
                        ['Paket Premium Dada atau Paha Atas Geprek (ayam dan nasi)', 13000], ['Paket Premium Dada atau Paha Atas Geprek dan Es Teh', 17000],
                        ['Paket Premium Dada atau Paha Atas Hot Spicy (ayam dan nasi)', 16000], ['Paket Premium Dada atau Paha Atas Hot Spicy dan Es Teh', 20000],
                        ['Dada atau Paha Bawah Hemat', 8000], ['Dada atau Paha Atas Premium', 10000], ['Ayam Goreng', 11000], ['Kulit Crispy', 8000],
                    ],
                    'Nasi' => [['Nasi Putih', 4000], ['Nasi Uduk', 4000]],
                    'Camilan' => [['Jamur Crispy', 6000], ['Tahu Crispy', 2000], ['Mendoan', 2000], ['Nugget', 2000]],
                    'Minuman' => [['Es Teh (isi ulang gratis)', 4000], ['Es Susu Segar', 10000]],
                ],
            ],
            [
                // Foto di daftar kelompok hanya foto makanan tanpa harga, jadi belum ada menu.
                'nama' => 'WM Pak Ndut Kare',
                'maps' => $maps('Yq2sPzgGGHGbj5HG6'),
                'menu' => [
                    'Nasi' => [['Nasi Kare Biasa', 7000], ['Nasi Kare Jumbo', 10000], ['Nasi Pecel Biasa', 8000], ['Nasi Pecel Jumbo', 11000]],
                    'Soto dan Bakso' => [['Soto Ayam Biasa', 7000], ['Soto Ayam Jumbo', 10000]],
                ],
            ],
            [
                'nama' => 'Namdwa Headquarters',
                'maps' => $maps('SbGoFLXmQektDmTv7'),
                'menu' => [
                    'Minuman' => [
                        ['Red Velvet', 23000], ['Matcha', 23000], ['Chocolate', 23000], ['Taro', 23000], ['Caramel Cookie', 23000],
                        ['Strawberry Matcha', 23000], ['Gummy Pop', 23000], ['Creamy Biscoff', 25000],
                        ['Lychee Tea', 23000], ['Strawberry Tea', 23000], ['Lemon Tea', 23000], ['Lemon Squash', 23000],
                        ['Lychee Fizz', 23000], ['Strawberry Lemonade', 23000], ['Blueberry Splash', 23000],
                        ['Mineral Water', 5000], ['Extra Shot', 8000], ['Oat Milk', 8000],
                    ],
                    'Ayam' => [
                        ['BBQ Chicken Katsu', 20000], ['BBQ Chicken Popcorn', 20000], ['Blackpepper Chicken Katsu', 20000],
                        ['Blackpepper Chicken Popcorn', 20000], ['Sambal Matah Chicken Katsu', 22000], ['Sambal Matah Chicken Popcorn', 22000],
                        ['Salted Egg Chicken Popcorn', 24000], ['Indomie Chicken Katsu', 20000], ['Indomie Chicken Popcorn', 20000],
                    ],
                    'Camilan' => [
                        ['French Fries', 16000], ['BBQ Crispy Tofu', 16000], ['Potato Chip', 18000], ['Chicken Strip', 20000],
                        ['62 Platter', 22000], ['Crispy Wonton', 18000], ['Fried Gyoza', 18000], ['Crab Dumpling', 18000],
                    ],
                ],
            ],
            [
                'nama' => 'Mie Oilin',
                'maps' => $maps('1t8qmBkYArEjQU2a6'),
                'menu' => [
                    'Mie' => [
                        ['Mie Keriting Polos (porsi standar)', 13000], ['Mie Keriting Ayam (porsi standar)', 18000], ['Mie Keriting Pangsit (porsi standar)', 23000],
                        ['Mie Keriting Bakso (porsi standar)', 23000], ['Mie Keriting Komplit (porsi standar)', 23000],
                        ['Mie Keriting Polos (porsi besar)', 17000], ['Mie Keriting Ayam (porsi besar)', 22000], ['Mie Keriting Pangsit (porsi besar)', 27000],
                        ['Mie Keriting Bakso (porsi besar)', 27000], ['Mie Keriting Komplit (porsi besar)', 27000],
                    ],
                    'Camilan' => [['Ekstra Sawi', 2000], ['Ekstra Bawang', 2000], ['Ekstra Ayam', 9000], ['Ekstra Pangsit', 5000], ['Ekstra Bakso', 5000], ['Ekstra Komplit', 5000]],
                ],
            ],
            [
                'nama' => 'Captain Chicken',
                'maps' => $maps('zcJqwyCXjJVm21ZV6'),
                'menu' => [
                    'Ayam' => [
                        ['Comeback Chicken Original', 15000], ['Comeback Chicken Spicy', 18000], ['Comeback Chicken Nashville', 20000],
                        ['Comeback Chicken Small Original', 10000], ['Comeback Chicken Small Spicy', 14000], ['Comeback Chicken Small Nashville', 17000],
                        ['Ala Carte Original Chicken', 17000], ['Ala Carte Spicy Chicken', 19000], ['Ala Carte Nashville Chicken', 20000],
                        ['Ala Carte Korean Chicken', 22000], ['Ala Carte Mental Chicken', 20000],
                        ['Nashville Chicken Rice', 25000], ['Korean Chicken Rice', 27000], ['Mental Chicken Rice', 25000],
                        ['Spicy Chicken Rice', 24000], ['Original Chicken Rice', 22000],
                        ['Great Burger', 16000], ['Spicy Burger', 18000],
                    ],
                    'Nasi' => [['Nasi', 3000], ['Kailan', 3000], ['Telur', 4000]],
                    'Minuman' => [['Pink Lava', 10000], ['Chocolate', 10000], ['Air Mineral', 4000], ['Es Teh', 3000]],
                ],
            ],
            [
                // Daftar kelompok belum memuat menu tempat ini.
                'nama' => 'Umayumcha UMS',
                'maps' => $maps('DJLbnc7nbyLeoy1Q6'),
                'menu' => [
                    'Camilan' => [
                        ['Dimsum 1 Biji (wortel, jamur, kepiting, lobster, udang, daging asap)', 4000], ['Dimsum 5 Biji', 20000], ['Bapao', 4000],
                    ],
                    'Ayam' => [['Ceker Kaki Naga', 13000]],
                ],
            ],
            [
                'nama' => 'We Cook Noodle UMS',
                'maps' => $maps('7oz8vhzJssNLsSoG6'),
                'menu' => [
                    'Mie' => [
                        ['ChunMie Basic (mie bulat)', 11000], ['ChunMie Ayam', 15000], ['ChunMie Sapi 25 gr', 20000], ['ChunMie Sapi 50 gr', 28000], ['ChunMie Toping Komplit', 39000],
                        ['ChunMie Special Basic (mie lebar)', 14000], ['ChunMie Special Ayam', 18000], ['ChunMie Special Sapi 25 gr', 25000], ['ChunMie Special Sapi 50 gr', 31000], ['ChunMie Special Toping Komplit', 42000],
                        ['TastyMie Basic (mie bulat)', 11000], ['TastyMie Ayam', 15000], ['TastyMie Sapi 25 gr', 20000], ['TastyMie Sapi 50 gr', 28000], ['TastyMie Toping Komplit', 39000],
                        ['TastyMie Special Basic (mie lebar)', 14000], ['TastyMie Special Ayam', 18000], ['TastyMie Special Sapi 25 gr', 25000], ['TastyMie Special Sapi 50 gr', 31000], ['TastyMie Special Toping Komplit', 42000],
                        ['Laksa Oriental (creamy)', 26000],
                    ],
                    'Camilan' => [
                        ['Dumpling (2 pcs)', 7000], ['Wonton (2 pcs)', 8000], ['Baso Jamur (2 pcs)', 9000], ['Daging Sapi 50 gr', 11000], ['Chili Oil', 3000],
                        ['Pangsit Crispy', 3000], ['Jamur', 6000], ['Scramble Egg', 7000], ['Upsize Mie', 3000], ['Upgrade Mie Special', 3000], ['Pokcoy', 2000], ['Kuah Laksa', 10000],
                    ],
                ],
            ],
            [
                'nama' => 'Mie Kalia UMS',
                'maps' => $maps('e6g3LoDoBSYuq6or8'),
                'menu' => [
                    'Mie' => [
                        ['Mie Ayam', 13000], ['Mie Bakso', 18000], ['Mie Pangsit', 18000], ['Mie Siomay', 18000], ['Mie Cakar', 18000],
                        ['Mie Bakso Pangsit', 23000], ['Mie Bakso Siomay', 23000], ['Mie Bakso Cakar', 23000], ['Mie Pangsit Siomay', 23000], ['Mie Pangsit Cakar', 23000], ['Mie Siomay Cakar', 23000],
                        ['Mie Bakso Cakar Pangsit', 28000], ['Mie Bakso Pangsit Siomay', 28000], ['Mie Pangsit Cakar Siomay', 28000], ['Mie Siomay Bakso Cakar', 28000], ['Mie Komplit', 33000],
                        ['Yamin Ayam', 14000], ['Yamin Bakso', 19000], ['Yamin Pangsit', 19000], ['Yamin Siomay', 19000], ['Yamin Cakar', 19000],
                        ['Yamin Bakso Pangsit', 24000], ['Yamin Bakso Siomay', 24000], ['Yamin Bakso Cakar', 24000], ['Yamin Pangsit Siomay', 24000], ['Yamin Pangsit Cakar', 24000], ['Yamin Siomay Cakar', 24000],
                        ['Yamin Bakso Cakar Pangsit', 29000], ['Yamin Bakso Pangsit Siomay', 29000], ['Yamin Pangsit Cakar Siomay', 29000], ['Yamin Siomay Bakso Cakar', 29000], ['Yamin Komplit', 34000],
                        ['Mie Ayam Kampung', 16000], ['Mie Pedas Singapore', 20000],
                    ],
                    'Soto dan Bakso' => [['Pangsit Kuah', 13000], ['Siomay Kuah', 13000], ['Bakso Kuah', 13000], ['Bakso Ikan Kuah', 13000], ['Sup Cakar Kalia', 13000], ['Pangsit Kuah Pedas', 17000]],
                    'Camilan' => [['Bakso Goreng', 3000], ['Pangsit Goreng', 3000], ['Martabak', 3000], ['Siomay Goreng', 3000], ['Pangsit Pedas', 17000], ['Cakar Pedas', 17000], ['Siomay Pedas', 17000], ['Jangek Siram Chili Oil Reguler', 10000], ['Jangek Siram Chili Oil Jumbo', 15000]],
                    'Minuman' => [['Teh Panas', 3000], ['Es Teh', 4000], ['Teh Kampul Panas', 4000], ['Es Teh Kampul', 5000], ['Jeruk Panas', 4000], ['Es Jeruk', 5000], ['Air Mineral', 4000], ['Es Teler Klasik', 15000], ['Es Teler Coklat', 15000]],
                ],
            ],
            [
                'nama' => 'ABB 2 Rajawali',
                'maps' => 'https://www.google.com/maps?cid=11842338242856817311',
                'pemilik' => 'pemilik3@jajanyuk.test',
                'menu' => $menuAbb,
            ],
        ];
    }
}
