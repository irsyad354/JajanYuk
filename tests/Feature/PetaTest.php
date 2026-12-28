<?php

namespace Tests\Feature;

use App\Console\Commands\AmbilTitikPeta;
use App\Models\TempatMakan;
use App\Models\User;
use App\Support\Kampus;
use Database\Seeders\DataContohSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PetaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DataContohSeeder::class);
    }

    public function test_jarak_dari_kampus(): void
    {
        $this->assertEqualsWithDelta(0, Kampus::jarakKm(Kampus::LATITUDE, Kampus::LONGITUDE), 0.001);
        // 0,01 derajat lintang ≈ 1,11 km
        $this->assertEqualsWithDelta(1.11, Kampus::jarakKm(Kampus::LATITUDE + 0.01, Kampus::LONGITUDE), 0.02);
        $this->assertSame('450 m', jarak_label(0.452));
        $this->assertSame('1,2 km', jarak_label(1.24));
    }

    public function test_halaman_peta_memuat_kampus_dan_tempat_terbit_saja(): void
    {
        $res = $this->get('/peta')->assertOk()->assertSee('data-peta', false);

        $res->assertSee((string) Kampus::LATITUDE, false)->assertSee((string) Kampus::LONGITUDE, false);
        $res->assertSee('Soto Seger Mbok Giyem')->assertSee('Penyetan Mas Bro');
        $res->assertDontSee('Salad Bowl Sehat')->assertDontSee('Angkringan Lik Man');
    }

    public function test_peta_fokus_ke_tempat_dan_abaikan_slug_tidak_valid(): void
    {
        $this->get('/peta?tempat=soto-seger-mbok-giyem')->assertOk()->assertSee('&quot;fokus&quot;:&quot;soto-seger-mbok-giyem&quot;', false);
        $this->get('/peta?tempat=tidak-ada')->assertOk();
    }

    public function test_tempat_tanpa_koordinat_tidak_muncul_di_peta(): void
    {
        $this->get('/peta')->assertSee('&quot;slug&quot;:&quot;soto-seger-mbok-giyem&quot;', false);

        TempatMakan::where('slug', 'soto-seger-mbok-giyem')->update(['latitude' => null, 'longitude' => null]);

        $this->get('/peta')->assertDontSee('&quot;slug&quot;:&quot;soto-seger-mbok-giyem&quot;', false)->assertSee('belum punya titik peta');
        // Tombol Google Maps tetap jadi aksi utama
        $this->get('/tempat/soto-seger-mbok-giyem')->assertOk()->assertDontSee('Buka di Peta JajanYuk')->assertSee('Buka di Google Maps');
    }

    public function test_detail_punya_peta_mini_dan_tautan_ke_peta(): void
    {
        $this->get('/tempat/mie-ayam-bu-sri-gonilan')
            ->assertOk()
            ->assertSee('data-peta', false)
            ->assertSee('Buka di Peta JajanYuk')
            ->assertSee('Buka di Google Maps')
            ->assertSee(route('home', ['tempat' => 'mie-ayam-bu-sri-gonilan']), false)
            ->assertSee('dari kampus UMS');
    }

    public function test_simpan_koordinat_dan_validasi(): void
    {
        $slamet = User::where('email', 'slamet@jajanyuk.test')->first();
        $tempat = $slamet->tempatMakan()->where('status', 'terbit')->first();
        $this->actingAs($slamet);

        $base = ['nama' => $tempat->nama, 'alamat' => $tempat->alamat, 'google_maps_url' => 'https://maps.app.goo.gl/abc'];
        $jam = $tempat->jamBuka->mapWithKeys(fn ($j) => [$j->hari => $j->tutup_seharian
            ? ['tutup_seharian' => '1']
            : ['buka' => substr($j->jam_buka, 0, 5), 'tutup' => substr($j->jam_tutup, 0, 5), 'tutup_seharian' => '0']])->all();

        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => '95', 'longitude' => '110.7'])
            ->assertSessionHasErrors('latitude');
        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => '-7.55'])
            ->assertSessionHasErrors('longitude');
        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => 'abc', 'longitude' => '110.7'])
            ->assertSessionHasErrors('latitude');

        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => '-7.5521', 'longitude' => '110.7488'])
            ->assertSessionHasNoErrors();
        $tempat->refresh();
        $this->assertEqualsWithDelta(-7.5521, $tempat->latitude, 0.00001);
        $this->assertEqualsWithDelta(110.7488, $tempat->longitude, 0.00001);

        $this->get(route('kelola.tempat.edit', $tempat))->assertOk()->assertSee('Titik lokasi di peta');
    }

    public function test_alamat_peta_lama_dialihkan_beserta_filternya(): void
    {
        $this->get('/?max=10000')->assertRedirect(route('home', ['max' => 10000]));
    }

    public function test_jam_yang_belum_diisi_tidak_disebut_tutup(): void
    {
        $tempat = TempatMakan::where('slug', 'mie-ayam-bu-sri-gonilan')->first();
        $tempat->jamBuka()->update(['jam_buka' => null, 'jam_tutup' => null, 'tutup_seharian' => false]);

        $this->get('/tempat/'.$tempat->slug)->assertOk()->assertSee('Jam buka belum diisi')->assertDontSee('Sedang tutup');
    }

    public function test_ambil_titik_dari_tautan_maps(): void
    {
        $this->assertSame([-7.5549631, 110.747798], AmbilTitikPeta::bacaKoordinat('https://www.google.com/maps/place/Soto/@-7.554973,110.6715488,13z/data=!3d-7.5549631!4d110.747798'));
        $this->assertNull(AmbilTitikPeta::bacaKoordinat('https://maps.app.goo.gl/abc'));

        TempatMakan::query()->update(['google_maps_url' => null]);
        $dekat = TempatMakan::where('slug', 'mie-ayam-bu-sri-gonilan')->first();
        $jauh = TempatMakan::where('slug', 'kopi-senja-pabelan')->first();
        $dekat->update(['google_maps_url' => 'https://maps.app.goo.gl/dekat', 'latitude' => null, 'longitude' => null]);
        $jauh->update(['google_maps_url' => 'https://maps.app.goo.gl/jauh', 'latitude' => null, 'longitude' => null]);
        Http::preventStrayRequests();
        Http::fake([
            'maps.app.goo.gl/dekat' => Http::response('', 302, ['Location' => 'https://www.google.com/maps/place/X/@-7.55,110.77,17z/data=!3d-7.5561!4d110.7702']),
            'maps.app.goo.gl/jauh' => Http::response('', 302, ['Location' => 'https://www.google.com/maps/place/Y/@-6.2,106.8,17z']),
        ]);

        $this->artisan('tempat:ambil-titik', ['--no-interaction' => true])->expectsOutputToContain('1 dari 2 titik terisi')->assertSuccessful();
        $this->assertEqualsWithDelta(-7.5561, $dekat->fresh()->latitude, 0.00001);
        $this->assertNull($jauh->fresh()->latitude);

        $this->artisan('tempat:ambil-titik')
            ->expectsQuestion('Titik (Enter untuk lewati)', 'ngawur')
            ->expectsQuestion('Titik (Enter untuk lewati)', '-6.2297465, 106.829518')
            ->expectsQuestion('Titik (Enter untuk lewati)', '-7.55812, 110.76934')
            ->expectsOutputToContain('1 dari 1 titik terisi')->assertSuccessful();
        $this->assertEqualsWithDelta(110.76934, $jauh->fresh()->longitude, 0.00001);
    }
}
