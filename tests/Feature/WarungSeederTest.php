<?php

namespace Tests\Feature;

use App\Models\FotoTempat;
use App\Models\JamBuka;
use App\Models\TempatMakan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WarungSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_berisi_warung_kelompok_dan_aman_diulang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(16, TempatMakan::count());
        $this->assertSame(16, TempatMakan::terbit()->count());
        $this->assertSame(0, TempatMakan::whereNull('alamat')->count());
        $this->assertSame(112, JamBuka::where(fn ($q) => $q->whereNotNull('jam_buka')->orWhere('tutup_seharian', true))->count());
        $this->assertSame(0, TempatMakan::whereNull('user_id')->count());
        $this->assertSame(2, User::where('email', 'pemilik@jajanyuk.test')->first()->tempatMakan()->count());

        $this->get('/peta')->assertOk()->assertSee('Mie Ayam Roman')->assertSee('images/piring/mie.svg', false)->assertSee('2 tempat belum punya titik peta');
        $this->get('/tempat/mas-itong')->assertOk()->assertSee('Nasi Sayur')->assertSee('Buka 24 jam')->assertSee('Buka sekarang');
    }

    public function test_data_lama_dilengkapi_tanpa_menimpa_perubahan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $flavfour = TempatMakan::where('nama', 'Flavfour')->first();
        $flavfour->forceFill(['nama' => 'Flavour', 'slug' => 'flavour', 'alamat' => null])->save();
        $itong = TempatMakan::where('nama', 'Mas Itong')->first();
        $itong->forceFill(['alamat' => 'Alamat dari pemilik'])->save();
        $itong->jamBuka()->where('hari', 0)->update(['jam_buka' => '07:00', 'jam_tutup' => '15:00']);
        $kare = TempatMakan::where('nama', 'WM Pak Ndut Kare')->first();
        $kare->menu()->delete();
        $kare->update(['status' => 'draft']);
        $jumlahMenu = $flavfour->menu()->count();

        $this->seed(DatabaseSeeder::class);

        $flavfour->refresh();
        $this->assertSame(['Flavfour', 'flavfour'], [$flavfour->nama, $flavfour->slug]);
        $this->assertStringContainsString('Al Kautsar', $flavfour->alamat);
        $this->assertSame($jumlahMenu, $flavfour->menu()->count());
        $this->assertSame('Alamat dari pemilik', $itong->fresh()->alamat);
        $this->assertSame('07:00', substr($itong->jamBuka()->where('hari', 0)->value('jam_buka'), 0, 5));
        $this->assertSame('terbit', $kare->fresh()->status);
        $this->assertSame(16, TempatMakan::count());
    }

    public function test_jam_lama_yang_keliru_diperbaiki_dan_sampai_habis_tampil(): void
    {
        $this->seed(DatabaseSeeder::class);
        $cari = fn (string $nama) => TempatMakan::where('nama', $nama)->first();
        $jumlah = $cari('Warung Jepun')->menu()->count();
        $cari('Warung Jepun')->jamBuka()->update(['jam_buka' => '08:00', 'jam_tutup' => '16:00']);
        $cari('Warung Jepun')->jamBuka()->where('hari', 2)->update(['jam_tutup' => '17:00']);
        $cari('Warung Jepun')->menu()->where('nama_menu', 'Cah Kangkung')->delete();
        $cari('Mie Ayam Roman')->jamBuka()->where('hari', 6)->update(['jam_buka' => null, 'jam_tutup' => null, 'tutup_seharian' => true]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('08:00 sampai 21:00', $cari('Warung Jepun')->jamBuka()->where('hari', 0)->first()->label);
        $this->assertSame('08:00 sampai 17:00', $cari('Warung Jepun')->jamBuka()->where('hari', 2)->first()->label);
        $this->assertSame($jumlah, $cari('Warung Jepun')->menu()->count());
        $this->assertSame('10:00 sampai 20:00', $cari('Mie Ayam Roman')->jamBuka()->where('hari', 6)->first()->label);

        $abb = $cari('ABB 2 Rajawali');
        $this->assertSame($cari('ABB 1 Garuda Mas')->user_id, $abb->user_id);
        $this->assertSame(35, $abb->menu()->count());
        $this->assertSame('12:30 sampai 22:00', $abb->jamBuka()->where('hari', 4)->first()->label);

        $kare = $cari('WM Pak Ndut Kare');
        $this->travelTo(now('Asia/Jakarta')->addDay()->setTime(4, 0));
        $this->assertFalse($kare->isBukaSekarang());
        $this->travelTo(now('Asia/Jakarta')->addDay()->setTime(9, 0));
        $this->assertNull($kare->isBukaSekarang());
        $this->get(route('tempat.show', $kare->slug))->assertSee('05:30 sampai habis');

        $jam = array_fill(0, 7, ['buka' => '06:00', 'tutup' => '', 'tutup_seharian' => '0']);
        $this->actingAs(User::where('role', 'admin')->first())->put(route('kelola.tempat.update', $kare), [
            'nama' => $kare->nama, 'alamat' => $kare->alamat, 'google_maps_url' => $kare->google_maps_url, 'jam' => $jam,
        ])->assertSessionHasNoErrors();
        $this->assertSame('06:00 sampai habis', $kare->jamBuka()->where('hari', 3)->first()->label);
    }

    public function test_foto_warung_terpasang_sekali_dan_menu_pak_ndut_benar(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $kare = TempatMakan::where('nama', 'WM Pak Ndut Kare')->first();
        $this->assertSame(['Nasi Kare Biasa', 'Nasi Kare Jumbo', 'Nasi Pecel Biasa', 'Nasi Pecel Jumbo', 'Soto Ayam Biasa', 'Soto Ayam Jumbo'], $kare->menu()->orderBy('nama_menu')->pluck('nama_menu')->all());
        $this->assertSame(15, FotoTempat::count());
        Storage::disk('public')->assertExists($kare->fotoUtama->path);
        $this->get(route('tempat.show', $kare->slug))->assertSee('Foto: zezrav di Google Maps');
    }

    public function test_halaman_menu(): void
    {
        $this->seed(DatabaseSeeder::class);
        $kare = TempatMakan::where('nama', 'WM Pak Ndut Kare')->first();
        $lain = TempatMakan::where('nama', 'Mas Itong')->first();
        $menu = $kare->menu()->where('nama_menu', 'Nasi Pecel Jumbo')->first();

        $this->get(route('menu.show', [$kare->slug, $menu]))->assertOk()->assertSee('Rp 11.000')->assertSee('Nasi Kare Biasa');
        $this->get(route('menu.show', [$lain->slug, $menu]))->assertNotFound();
        $kare->update(['status' => 'disembunyikan']);
        $this->get(route('menu.show', [$kare->slug, $menu]))->assertNotFound();
    }

    public function test_halaman_awal_menampilkan_kategori_dan_warung_yang_buka(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->travelTo(now('Asia/Jakarta')->next('Tuesday')->setTime(12, 0));
        $this->get('/')->assertOk()->assertSee('15 dari 16 warung sedang buka')
            ->assertSee(e(route('home', ['kategori' => ['mie']])), false)->assertDontSee('data-lihat-peta', false);

        TempatMakan::query()->update(['status' => 'disembunyikan']);
        $this->get('/')->assertOk()->assertSee('Semua sedang tutup');
    }
}
