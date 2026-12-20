<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuRatingFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pemilik;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->pemilik = User::where('role', 'pemilik_toko')->firstOrFail();
        $this->customer = User::where('role', 'customer')->firstOrFail();
    }

    public function test_admin_dapat_mengelola_crud_kategori_makanan(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.kategori.index'))
            ->assertStatus(200)
            ->assertSee('Makanan Berat');

        // Create kategori dengan slug otomatis
        $this->actingAs($this->admin)
            ->post(route('admin.kategori.store'), [
                'nama' => 'Soto & Sup Hangat',
                'deskripsi' => 'Aneka soto ayam, soto daging, dan sup segar.',
                'icon' => 'bowl-food',
            ])
            ->assertRedirect(route('admin.kategori.index'));

        $kategori = Kategori::where('nama', 'Soto & Sup Hangat')->firstOrFail();
        $this->assertSame('soto-sup-hangat', $kategori->slug);

        // Update kategori
        $this->actingAs($this->admin)
            ->put(route('admin.kategori.update', $kategori), [
                'nama' => 'Soto & Kuah Segar',
                'slug' => 'soto-kuah-segar',
                'deskripsi' => 'Diperbarui oleh admin.',
                'icon' => 'bowl-food',
            ])
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseHas('kategori', [
            'id' => $kategori->id,
            'nama' => 'Soto & Kuah Segar',
            'slug' => 'soto-kuah-segar',
        ]);

        // Delete kategori kosong berhasil
        $this->actingAs($this->admin)
            ->delete(route('admin.kategori.destroy', $kategori))
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseMissing('kategori', ['id' => $kategori->id]);
    }

    public function test_admin_tidak_dapat_menghapus_kategori_yang_masih_memiliki_menu(): void
    {
        $kategoriTerpakai = Kategori::whereHas('menu')->firstOrFail();

        $this->actingAs($this->admin)
            ->delete(route('admin.kategori.destroy', $kategoriTerpakai))
            ->assertRedirect(route('admin.kategori.index'))
            ->assertSessionHas('warning');

        $this->assertDatabaseHas('kategori', ['id' => $kategoriTerpakai->id]);
    }

    public function test_non_admin_tidak_dapat_mengakses_crud_kategori_dan_menu_admin(): void
    {
        $this->actingAs($this->pemilik)
            ->get(route('admin.kategori.index'))
            ->assertStatus(403);

        $this->actingAs($this->customer)
            ->get(route('admin.kategori.index'))
            ->assertStatus(403);

        $this->actingAs($this->pemilik)
            ->get(route('admin.menu.index'))
            ->assertStatus(403);
    }

    public function test_admin_dapat_mengelola_semua_menu(): void
    {
        $tempat = TempatMakan::firstOrFail();
        $kategori = Kategori::firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.menu.store'), [
                'tempat_makan_id' => $tempat->id,
                'kategori_id' => $kategori->id,
                'nama_menu' => 'Paket Hemat Mahasiswa Admin',
                'harga' => 11000,
                'deskripsi' => 'Ditambahkan melalui panel admin.',
                'is_tersedia' => '1',
            ])
            ->assertRedirect(route('admin.menu.index'));

        $menu = Menu::where('nama_menu', 'Paket Hemat Mahasiswa Admin')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.menu.update', $menu), [
                'tempat_makan_id' => $tempat->id,
                'kategori_id' => $kategori->id,
                'nama_menu' => 'Paket Hemat Mahasiswa Revisi',
                'harga' => 12500,
                'deskripsi' => 'Harga diperbarui.',
                'is_tersedia' => '0',
            ])
            ->assertRedirect(route('admin.menu.index'));

        $this->assertDatabaseHas('menu', [
            'id' => $menu->id,
            'nama_menu' => 'Paket Hemat Mahasiswa Revisi',
            'harga' => 12500,
            'is_tersedia' => 0,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.menu.destroy', $menu))
            ->assertRedirect(route('admin.menu.index'));

        $this->assertDatabaseMissing('menu', ['id' => $menu->id]);
    }

    public function test_pemilik_dapat_crud_menu_dengan_upload_foto_dan_langsung_tayang(): void
    {
        Storage::fake('public');

        $tempatTerbit = TempatMakan::where('user_id', $this->pemilik->id)
            ->where('status_publikasi', 'terbit')
            ->firstOrFail();
        $kategori = Kategori::firstOrFail();

        // Create menu dengan foto upload
        $this->actingAs($this->pemilik)
            ->post(route('pemilik.menu.store'), [
                'tempat_makan_id' => $tempatTerbit->id,
                'kategori_id' => $kategori->id,
                'nama_menu' => 'Ayam Bakar Madu UMS',
                'harga' => 16000,
                'deskripsi' => 'Ayam bakar bumbu madu spesial.',
                'foto' => UploadedFile::fake()->image('ayam-bakar.jpg'),
                'is_tersedia' => '1',
            ])
            ->assertRedirect(route('pemilik.menu.index', ['tempat_makan_id' => $tempatTerbit->id]));

        $menu = Menu::where('nama_menu', 'Ayam Bakar Madu UMS')->firstOrFail();
        $this->assertNotNull($menu->foto);
        Storage::disk('public')->assertExists($menu->foto);
        $oldFotoPath = $menu->foto;

        // Tempat makan tetap terbit & menu langsung muncul di halaman publik
        $tempatTerbit->refresh();
        $this->assertSame('terbit', $tempatTerbit->status_publikasi);

        $this->get(route('tempat-makan.detail', $tempatTerbit->slug))
            ->assertStatus(200)
            ->assertSee('Ayam Bakar Madu UMS')
            ->assertSee('16.000');

        // Update harga & ganti foto -> tetap terbit dan langsung tampil
        $this->actingAs($this->pemilik)
            ->put(route('pemilik.menu.update', $menu), [
                'tempat_makan_id' => $tempatTerbit->id,
                'kategori_id' => $kategori->id,
                'nama_menu' => 'Ayam Bakar Madu Jumbo',
                'harga' => 18500,
                'deskripsi' => 'Porsi lebih besar.',
                'foto' => UploadedFile::fake()->image('ayam-jumbo.jpg'),
                'is_tersedia' => '1',
            ])
            ->assertRedirect(route('pemilik.menu.index', ['tempat_makan_id' => $tempatTerbit->id]));

        $menu->refresh();
        $tempatTerbit->refresh();
        $this->assertSame('terbit', $tempatTerbit->status_publikasi);
        $this->assertNotSame($oldFotoPath, $menu->foto);
        Storage::disk('public')->assertMissing($oldFotoPath);
        Storage::disk('public')->assertExists($menu->foto);

        $this->get(route('tempat-makan.detail', $tempatTerbit->slug))
            ->assertStatus(200)
            ->assertSee('Ayam Bakar Madu Jumbo')
            ->assertSee('18.500');

        // Toggle ketersediaan
        $this->actingAs($this->pemilik)
            ->patch(route('pemilik.menu.toggle', $menu))
            ->assertRedirect();

        $this->assertFalse($menu->fresh()->is_tersedia);

        // Delete menu menghapus file foto lokal
        $currentFoto = $menu->foto;
        $this->actingAs($this->pemilik)
            ->delete(route('pemilik.menu.destroy', $menu))
            ->assertRedirect(route('pemilik.menu.index', ['tempat_makan_id' => $tempatTerbit->id]));

        $this->assertDatabaseMissing('menu', ['id' => $menu->id]);
        Storage::disk('public')->assertMissing($currentFoto);
    }

    public function test_pemilik_tidak_dapat_mengelola_menu_milik_pemilik_lain(): void
    {
        $pemilikLain = User::create([
            'name' => 'Pemilik Lain',
            'email' => 'pemilik-lain@jajanyuk.test',
            'password' => Hash::make('password'),
            'role' => 'pemilik_toko',
            'no_telp' => '081299999999',
        ]);

        $tempatMilikSlamet = TempatMakan::where('user_id', $this->pemilik->id)->firstOrFail();
        $menuMilikSlamet = Menu::where('tempat_makan_id', $tempatMilikSlamet->id)->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $this->actingAs($pemilikLain)
            ->post(route('pemilik.menu.store'), [
                'tempat_makan_id' => $tempatMilikSlamet->id,
                'kategori_id' => $kategori->id,
                'nama_menu' => 'Menu Bajakan',
                'harga' => 10000,
            ])
            ->assertStatus(403);

        $this->actingAs($pemilikLain)
            ->get(route('pemilik.menu.edit', $menuMilikSlamet))
            ->assertStatus(403);

        $this->actingAs($pemilikLain)
            ->put(route('pemilik.menu.update', $menuMilikSlamet), [
                'tempat_makan_id' => $tempatMilikSlamet->id,
                'kategori_id' => $kategori->id,
                'nama_menu' => 'Menu Diubah Orang Lain',
                'harga' => 5000,
            ])
            ->assertStatus(403);

        $this->actingAs($pemilikLain)
            ->patch(route('pemilik.menu.toggle', $menuMilikSlamet))
            ->assertStatus(403);

        $this->actingAs($pemilikLain)
            ->delete(route('pemilik.menu.destroy', $menuMilikSlamet))
            ->assertStatus(403);
    }

    public function test_customer_dapat_memberi_memperbarui_dan_menghapus_rating_satu_per_menu(): void
    {
        $menuBelumDirating = Menu::whereDoesntHave('ratings', function ($query): void {
            $query->where('user_id', $this->customer->id);
        })->firstOrFail();

        // Beri rating baru (4 bintang)
        $this->actingAs($this->customer)
            ->from(route('tempat-makan.detail', $menuBelumDirating->tempatMakan->slug))
            ->post(route('customer.rating.store', $menuBelumDirating), [
                'rating' => 4,
            ])
            ->assertRedirect(route('tempat-makan.detail', $menuBelumDirating->tempatMakan->slug))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ratings', [
            'user_id' => $this->customer->id,
            'menu_id' => $menuBelumDirating->id,
            'rating' => 4,
        ]);

        // Perbarui rating pada menu yang sama (2 bintang) -> tetap 1 record aktif
        $this->actingAs($this->customer)
            ->post(route('customer.rating.store', $menuBelumDirating), [
                'rating' => 2,
            ])
            ->assertRedirect();

        $this->assertSame(
            1,
            Rating::where('user_id', $this->customer->id)
                ->where('menu_id', $menuBelumDirating->id)
                ->count()
        );
        $this->assertDatabaseHas('ratings', [
            'user_id' => $this->customer->id,
            'menu_id' => $menuBelumDirating->id,
            'rating' => 2,
        ]);

        // Hapus rating milik sendiri
        $rating = Rating::where('user_id', $this->customer->id)
            ->where('menu_id', $menuBelumDirating->id)
            ->firstOrFail();

        $this->actingAs($this->customer)
            ->delete(route('customer.rating.destroy', $rating))
            ->assertRedirect();

        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }

    public function test_validasi_dan_otorisasi_rating_menu(): void
    {
        $menu = Menu::firstOrFail();

        // Guest diarahkan ke login
        $this->post(route('customer.rating.store', $menu), ['rating' => 5])
            ->assertRedirect(route('login'));

        // Pemilik toko & admin ditolak (403)
        $this->actingAs($this->pemilik)
            ->post(route('customer.rating.store', $menu), ['rating' => 5])
            ->assertStatus(403);

        $this->actingAs($this->admin)
            ->post(route('customer.rating.store', $menu), ['rating' => 5])
            ->assertStatus(403);

        // Nilai rating di luar 1-5 ditolak validasi
        $this->actingAs($this->customer)
            ->post(route('customer.rating.store', $menu), ['rating' => 6])
            ->assertSessionHasErrors('rating');

        $this->actingAs($this->customer)
            ->post(route('customer.rating.store', $menu), ['rating' => 0])
            ->assertSessionHasErrors('rating');

        // Menu pada tempat makan yang belum terbit tidak bisa dirating
        $tempatDraft = TempatMakan::create([
            'user_id' => $this->pemilik->id,
            'nama' => 'Warung Masih Draft',
            'slug' => 'warung-masih-draft',
            'alamat' => 'Jl. Pabelan No. 1',
            'status_publikasi' => 'draft',
        ]);
        $menuDraft = Menu::create([
            'tempat_makan_id' => $tempatDraft->id,
            'kategori_id' => Kategori::firstOrFail()->id,
            'nama_menu' => 'Menu Rahasia Draft',
            'harga' => 9000,
            'is_tersedia' => true,
        ]);

        $this->actingAs($this->customer)
            ->post(route('customer.rating.store', $menuDraft), ['rating' => 5])
            ->assertStatus(403);

        // Customer lain tidak dapat menghapus rating customer pertama
        $customerLain = User::create([
            'name' => 'Mahasiswa Lain',
            'email' => 'mhs-lain@jajanyuk.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $ratingCustomer1 = Rating::where('user_id', $this->customer->id)->firstOrFail();

        $this->actingAs($customerLain)
            ->delete(route('customer.rating.destroy', $ratingCustomer1))
            ->assertStatus(403);
    }

    public function test_dashboard_customer_dan_halaman_detail_menampilkan_rating_dan_rekomendasi(): void
    {
        $tempat = TempatMakan::where('status_publikasi', 'terbit')->firstOrFail();

        $this->actingAs($this->customer)
            ->get(route('tempat-makan.detail', $tempat->slug))
            ->assertStatus(200)
            ->assertSee('Rating Anda:')
            ->assertSee('Beri Rating:');

        $this->actingAs($this->customer)
            ->get(route('customer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Riwayat Rating Menu Saya')
            ->assertSee('Rekomendasi Kuliner Untukmu')
            ->assertSee('Es Teh Manis Jumbo Kampus');
    }
}
