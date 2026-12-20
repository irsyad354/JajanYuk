<?php

namespace Tests\Feature;

use App\Models\FotoTempat;
use App\Models\TempatMakan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TempatMakanTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;

    private User $pemilikLain;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->pemilik = User::where('email', 'slamet@jajanyuk.test')->firstOrFail();
        $this->customer = User::where('email', 'mahasiswa@jajanyuk.test')->firstOrFail();
        $this->pemilikLain = User::factory()->create([
            'name' => 'Bu Sari (Pemilik Lain)',
            'email' => 'sari@jajanyuk.test',
            'role' => 'pemilik_toko',
            'no_telp' => '081299998888',
        ]);
    }

    public function test_halaman_kelola_tempat_makan_terlindungi_peran_pemilik_toko(): void
    {
        $this->get(route('pemilik.tempat-makan.index'))->assertRedirect(route('login'));
        $this->get(route('pemilik.tempat-makan.create'))->assertRedirect(route('login'));

        $this->actingAs($this->customer)
            ->get(route('pemilik.tempat-makan.index'))
            ->assertForbidden();
    }

    public function test_pemilik_dapat_melihat_daftar_tempat_makan_dan_filter_status_atau_pencarian(): void
    {
        TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Kedai Kopi Draft UMS',
            'slug' => 'kedai-kopi-draft-ums',
            'alamat' => 'Jl. Mendungan Raya No. 5, Pabelan',
            'status_publikasi' => TempatMakan::STATUS_DRAFT,
        ]);

        TempatMakan::create([
            'user_id' => $this->pemilikLain->id,
            'nama' => 'Warung Milik Orang Lain',
            'slug' => 'warung-milik-orang-lain',
            'alamat' => 'Jl. Gonilan No. 99',
            'status_publikasi' => TempatMakan::STATUS_TERBIT,
        ]);

        $response = $this->actingAs($this->pemilik)->get(route('pemilik.tempat-makan.index'));
        $response->assertOk()
            ->assertSee('Warung Makan Barokah UMS')
            ->assertSee('Kedai Kopi Draft UMS')
            ->assertDontSee('Warung Milik Orang Lain');

        $draftFilter = $this->actingAs($this->pemilik)
            ->get(route('pemilik.tempat-makan.index', ['status' => TempatMakan::STATUS_DRAFT]));
        $draftFilter->assertOk()
            ->assertSee('Kedai Kopi Draft UMS')
            ->assertDontSee('Warung Makan Barokah UMS');

        $searchFilter = $this->actingAs($this->pemilik)
            ->get(route('pemilik.tempat-makan.index', ['q' => 'Mendungan']));
        $searchFilter->assertOk()
            ->assertSee('Kedai Kopi Draft UMS')
            ->assertDontSee('Warung Makan Barokah UMS');
    }

    public function test_pemilik_dapat_membuat_tempat_makan_sebagai_draft_beserta_galeri_foto_awal(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->pemilik)
            ->post(route('pemilik.tempat-makan.store'), [
                'nama' => 'Ayam Bakar Pabelan',
                'deskripsi' => 'Ayam bakar bumbu madu khas mahasiswa UMS.',
                'alamat' => 'Jl. Garuda Mas No. 45, Pabelan, Kartasura',
                'google_maps_url' => 'https://maps.app.goo.gl/ContohLinkUMS',
                'action' => TempatMakan::STATUS_DRAFT,
                'fotos' => [
                    $this->fakeImage('depan.png'),
                    $this->fakeImage('dalam.png'),
                ],
                'captions' => [
                    'Tampak depan warung',
                    'Area makan lesehan',
                ],
            ]);

        $tempat = TempatMakan::where('nama', 'Ayam Bakar Pabelan')->firstOrFail();

        $response->assertRedirect(route('pemilik.tempat-makan.show', $tempat));
        $this->assertTrue($tempat->isDraft());
        $this->assertSame('ayam-bakar-pabelan', $tempat->slug);
        $this->assertSame('https://maps.app.goo.gl/ContohLinkUMS', $tempat->google_maps_url);

        $fotos = $tempat->fotoTempat()->orderBy('id')->get();
        $this->assertCount(2, $fotos);
        $this->assertTrue($fotos[0]->is_utama);
        $this->assertSame('Tampak depan warung', $fotos[0]->caption);
        $this->assertFalse($fotos[1]->is_utama);
        $this->assertSame('Area makan lesehan', $fotos[1]->caption);

        Storage::disk('public')->assertExists($fotos[0]->storageDiskPath());
        Storage::disk('public')->assertExists($fotos[1]->storageDiskPath());
    }

    public function test_validasi_alamat_dan_tautan_google_maps(): void
    {
        $invalidResponse = $this->actingAs($this->pemilik)
            ->post(route('pemilik.tempat-makan.store'), [
                'nama' => 'Warung Uji Maps',
                'alamat' => 'Pendek',
                'google_maps_url' => 'https://bukan-google-maps.example.com/lokasi',
            ]);

        $invalidResponse->assertSessionHasErrors(['alamat', 'google_maps_url']);

        $validUrls = [
            'https://maps.google.com/?q=Universitas+Muhammadiyah+Surakarta',
            'https://www.google.com/maps/place/UMS',
            'https://www.google.co.id/maps/@-7.558,110.771,15z',
            'https://maps.app.goo.gl/AbCdEf123',
            'https://goo.gl/maps/XYZ123',
        ];

        foreach ($validUrls as $idx => $url) {
            $resp = $this->actingAs($this->pemilik)
                ->post(route('pemilik.tempat-makan.store'), [
                    'nama' => "Warung Valid Maps {$idx}",
                    'alamat' => 'Jl. Ahmad Yani No. 10, Pabelan, Kartasura',
                    'google_maps_url' => $url,
                    'action' => TempatMakan::STATUS_DRAFT,
                ]);
            $resp->assertSessionHasNoErrors();
        }
    }

    public function test_pemilik_dapat_memperbarui_informasi_alamat_dan_google_maps(): void
    {
        $tempat = TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Warung Lama',
            'slug' => 'warung-lama',
            'deskripsi' => 'Deskripsi lama',
            'alamat' => 'Jl. Lama No. 1, Pabelan',
            'google_maps_url' => 'https://maps.google.com/?q=Lama',
            'status_publikasi' => TempatMakan::STATUS_DITOLAK,
            'alasan_penolakan' => 'Alamat kurang jelas',
        ]);

        $response = $this->actingAs($this->pemilik)
            ->put(route('pemilik.tempat-makan.update', $tempat), [
                'nama' => 'Warung Baru UMS',
                'deskripsi' => 'Deskripsi terbaru',
                'alamat' => 'Jl. Garuda Mas No. 88, Gonilan, Kartasura',
                'google_maps_url' => 'https://www.google.com/maps/place/Gonilan',
                'status_publikasi' => TempatMakan::STATUS_MENUNGGU_VERIFIKASI,
            ]);

        $response->assertRedirect(route('pemilik.tempat-makan.edit', $tempat));

        $tempat->refresh();
        $this->assertSame('Warung Baru UMS', $tempat->nama);
        $this->assertSame('warung-baru-ums', $tempat->slug);
        $this->assertSame('Jl. Garuda Mas No. 88, Gonilan, Kartasura', $tempat->alamat);
        $this->assertSame('https://www.google.com/maps/place/Gonilan', $tempat->google_maps_url);
        $this->assertTrue($tempat->isMenungguVerifikasi());
        $this->assertNull($tempat->alasan_penolakan);
    }

    public function test_mengedit_tempat_yang_sudah_terbit_tidak_menghilangkan_status_terbit(): void
    {
        $tempat = TempatMakan::where('slug', 'warung-makan-barokah-ums')->firstOrFail();

        $response = $this->actingAs($this->pemilik)
            ->put(route('pemilik.tempat-makan.update', $tempat), [
                'nama' => $tempat->nama,
                'deskripsi' => 'Deskripsi diperbarui oleh pemilik.',
                'alamat' => $tempat->alamat,
                'google_maps_url' => $tempat->google_maps_url,
                'action' => 'save',
            ]);

        $response->assertRedirect(route('pemilik.tempat-makan.edit', $tempat));
        $tempat->refresh();
        $this->assertTrue($tempat->isTerbit());
        $this->assertSame('Deskripsi diperbarui oleh pemilik.', $tempat->deskripsi);
    }

    public function test_manajemen_status_draft_menyembunyikan_dari_publik_dan_membatasi_status_terlarang(): void
    {
        $tempat = TempatMakan::where('slug', 'warung-makan-barokah-ums')->firstOrFail();

        // Sebelumnya tampil di publik
        $this->get(route('home'))->assertSee($tempat->nama);
        $this->get(route('tempat-makan.detail', $tempat->slug))->assertOk();

        // Pemilik tidak boleh langsung set status menjadi 'terbit' atau 'ditolak'
        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.tempat-makan.status', $tempat), [
                'status_publikasi' => TempatMakan::STATUS_TERBIT,
            ])
            ->assertSessionHasErrors('status_publikasi');

        // Pemilik mengubah ke Draft -> langsung tersembunyi dari publik
        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.tempat-makan.status', $tempat), [
                'status_publikasi' => TempatMakan::STATUS_DRAFT,
            ])
            ->assertSessionHasNoErrors();

        $tempat->refresh();
        $this->assertTrue($tempat->isDraft());

        // Pengunjung publik tidak boleh melihat tempat makan yang berstatus Draft
        auth()->logout();
        session()->flush();
        $this->get(route('home'))->assertDontSee($tempat->nama);
        $this->get(route('tempat-makan.detail', $tempat->slug))->assertNotFound();

        // Pemilik mengeluarkan dari Draft ke Menunggu Verifikasi
        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.tempat-makan.status', $tempat), [
                'status_publikasi' => TempatMakan::STATUS_MENUNGGU_VERIFIKASI,
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($tempat->fresh()->isMenungguVerifikasi());
    }

    public function test_pemilik_dapat_mengelola_galeri_foto_upload_caption_utama_dan_hapus(): void
    {
        Storage::fake('public');

        $tempat = TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Warung Galeri Test',
            'slug' => 'warung-galeri-test',
            'alamat' => 'Jl. Mendungan Barat No. 7, Pabelan',
            'status_publikasi' => TempatMakan::STATUS_DRAFT,
        ]);

        // Buka halaman galeri
        $this->actingAs($this->pemilik)
            ->get(route('pemilik.tempat-makan.galeri.index', $tempat))
            ->assertOk()
            ->assertSee('Warung Galeri Test');

        // Upload 2 foto
        $this->actingAs($this->pemilik)
            ->post(route('pemilik.tempat-makan.galeri.store', $tempat), [
                'fotos' => [
                    $this->fakeImage('foto1.png'),
                    $this->fakeImage('foto2.png'),
                ],
                'caption' => 'Suasana warung',
                'is_utama' => '1',
            ])
            ->assertSessionHasNoErrors();

        $fotos = $tempat->fotoTempat()->orderBy('id')->get();
        $this->assertCount(2, $fotos);
        $this->assertTrue($fotos[0]->is_utama);
        $this->assertFalse($fotos[1]->is_utama);

        // Edit caption foto kedua
        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.tempat-makan.galeri.update', [$tempat, $fotos[1]]), [
                'caption' => 'Area parkir motor luas',
            ])
            ->assertSessionHasNoErrors();
        $this->assertSame('Area parkir motor luas', $fotos[1]->fresh()->caption);

        // Jadikan foto kedua sebagai foto utama
        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.tempat-makan.galeri.utama', [$tempat, $fotos[1]]))
            ->assertSessionHasNoErrors();
        $this->assertFalse($fotos[0]->fresh()->is_utama);
        $this->assertTrue($fotos[1]->fresh()->is_utama);

        // Hapus foto utama -> foto pertama otomatis dipromosikan menjadi foto utama
        $deletedPath = $fotos[1]->storageDiskPath();
        $this->actingAs($this->pemilik)
            ->delete(route('pemilik.tempat-makan.galeri.destroy', [$tempat, $fotos[1]]))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($deletedPath);
        $this->assertDatabaseMissing('foto_tempat', ['id' => $fotos[1]->id]);
        $this->assertTrue($fotos[0]->fresh()->is_utama);
    }

    public function test_galeri_membatasi_maksimal_sepuluh_foto_per_tempat_makan(): void
    {
        Storage::fake('public');

        $tempat = TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Warung Penuh Foto',
            'slug' => 'warung-penuh-foto',
            'alamat' => 'Jl. Pabelan Timur No. 22',
            'status_publikasi' => TempatMakan::STATUS_DRAFT,
        ]);

        for ($i = 1; $i <= 9; $i++) {
            FotoTempat::create([
                'tempat_makan_id' => $tempat->id,
                'foto_path' => "tempat-makan/{$tempat->id}/dummy-{$i}.jpg",
                'is_utama' => $i === 1,
            ]);
        }

        // Upload 2 foto lagi (9 + 2 = 11 > 10) harus ditolak
        $this->actingAs($this->pemilik)
            ->post(route('pemilik.tempat-makan.galeri.store', $tempat), [
                'fotos' => [
                    $this->fakeImage('extra1.png'),
                    $this->fakeImage('extra2.png'),
                ],
            ])
            ->assertSessionHasErrors('fotos');

        $this->assertSame(9, $tempat->fotoTempat()->count());
    }

    public function test_pemilik_dapat_menghapus_tempat_makan_beserta_file_galeri(): void
    {
        Storage::fake('public');

        $tempat = TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Warung Akan Dihapus',
            'slug' => 'warung-akan-dihapus',
            'alamat' => 'Jl. Kartasura Lama No. 3',
            'status_publikasi' => TempatMakan::STATUS_DRAFT,
        ]);

        $path = $this->fakeImage('hapus.png')->store("tempat-makan/{$tempat->id}", 'public');
        FotoTempat::create([
            'tempat_makan_id' => $tempat->id,
            'foto_path' => $path,
            'is_utama' => true,
        ]);

        Storage::disk('public')->assertExists($path);

        $this->actingAs($this->pemilik)
            ->delete(route('pemilik.tempat-makan.destroy', $tempat))
            ->assertRedirect(route('pemilik.dashboard'));

        $this->assertDatabaseMissing('tempat_makan', ['id' => $tempat->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_pemilik_lain_tidak_dapat_mengubah_atau_menghapus_tempat_makan_dan_galeri_orang_lain(): void
    {
        $tempat = TempatMakan::where('slug', 'warung-makan-barokah-ums')->firstOrFail();
        $foto = $tempat->fotoTempat()->firstOrFail();

        $this->actingAs($this->pemilikLain)
            ->get(route('pemilik.tempat-makan.show', $tempat))
            ->assertForbidden();

        $this->actingAs($this->pemilikLain)
            ->get(route('pemilik.tempat-makan.edit', $tempat))
            ->assertForbidden();

        $this->actingAs($this->pemilikLain)
            ->put(route('pemilik.tempat-makan.update', $tempat), [
                'nama' => 'Dibajak',
                'alamat' => 'Jl. Bajak Laut No. 100',
            ])
            ->assertForbidden();

        $this->actingAs($this->pemilikLain)
            ->patch(route('pemilik.tempat-makan.status', $tempat), [
                'status_publikasi' => TempatMakan::STATUS_DRAFT,
            ])
            ->assertForbidden();

        $this->actingAs($this->pemilikLain)
            ->delete(route('pemilik.tempat-makan.destroy', $tempat))
            ->assertForbidden();

        $this->actingAs($this->pemilikLain)
            ->get(route('pemilik.tempat-makan.galeri.index', $tempat))
            ->assertForbidden();

        $this->actingAs($this->pemilikLain)
            ->patch(route('pemilik.tempat-makan.galeri.utama', [$tempat, $foto]))
            ->assertForbidden();

        // Cek isolasi foto lintas tempat makan milik pemilik yang sama
        $tempatLainMilikSendiri = TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Warung Kedua Slamet',
            'slug' => 'warung-kedua-slamet',
            'alamat' => 'Jl. Pabelan Baru No. 9',
            'status_publikasi' => TempatMakan::STATUS_DRAFT,
        ]);

        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.tempat-makan.galeri.utama', [$tempatLainMilikSendiri, $foto]))
            ->assertNotFound();
    }

    public function test_halaman_create_show_edit_dan_dashboard_filter_dapat_dirender_serta_tolak_file_non_gambar(): void
    {
        $tempat = TempatMakan::where('slug', 'warung-makan-barokah-ums')->firstOrFail();

        $this->actingAs($this->pemilik)
            ->get(route('pemilik.dashboard', ['status' => TempatMakan::STATUS_TERBIT]))
            ->assertOk()
            ->assertSee($tempat->nama);

        $this->actingAs($this->pemilik)
            ->get(route('pemilik.tempat-makan.create'))
            ->assertOk()
            ->assertSee('Daftarkan Tempat Makan');

        $this->actingAs($this->pemilik)
            ->get(route('pemilik.tempat-makan.show', $tempat))
            ->assertOk()
            ->assertSee($tempat->nama)
            ->assertSee($tempat->alamat);

        $this->actingAs($this->pemilik)
            ->get(route('pemilik.tempat-makan.edit', $tempat))
            ->assertOk()
            ->assertSee('Edit Tempat Makan');

        $this->actingAs($this->pemilik)
            ->post(route('pemilik.tempat-makan.galeri.store', $tempat), [
                'fotos' => [
                    UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                ],
            ])
            ->assertSessionHasErrors('fotos.0');
    }

    /**
     * Membuat file gambar PNG 1x1 valid tanpa bergantung pada ekstensi GD.
     */
    private function fakeImage(string $filename = 'foto.png'): UploadedFile
    {
        $pngBinary = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBinary);
    }
}
