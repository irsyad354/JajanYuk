<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\TempatMakan;
use App\Models\User;
use Database\Seeders\DataContohSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DataContohSeeder::class);
        $this->admin = User::where('role', 'admin')->first();
        $this->actingAs($this->admin);
    }

    public function test_ringkasan_menampilkan_antrean_dan_data_yang_kurang(): void
    {
        $this->get('/admin/dashboard')->assertOk()
            ->assertSee('1 pengajuan menunggu diperiksa')
            ->assertSee('Salad Bowl Sehat')
            ->assertSee('Bakmi Jowo Pak Gareng')
            ->assertSee('Titik peta');

        Pengajuan::where('status', 'menunggu')->update(['status' => 'ditarik']);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Tidak ada pengajuan yang menunggu');
    }

    public function test_ringkasan_tetap_terbuka_saat_data_kosong(): void
    {
        TempatMakan::all()->each->delete();
        User::where('role', '!=', 'admin')->delete();

        $this->get('/admin/dashboard')->assertOk()->assertSee('0 tempat makan')->assertSee('Belum ada kejadian');
    }

    public function test_daftar_menu_bisa_disaring_dan_stok_diubah(): void
    {
        $menu = Menu::where('nama_menu', 'Bakso Urat Jumbo')->first();

        $this->get('/admin/menu?q=bakso+urat')->assertOk()->assertSee('Bakso Urat Jumbo')->assertDontSee('Americano');
        $this->get('/admin/menu?kategori=minuman-kopi')->assertOk()->assertSee('Minuman')->assertDontSee('Bakso Urat Jumbo');

        $this->patch(route('admin.menu.stok', $menu))->assertSessionHas('success');
        $this->assertFalse($menu->fresh()->is_tersedia);
        $this->get('/admin/menu?stok=habis')->assertSee('Bakso Urat Jumbo');
    }

    public function test_tambah_dan_hapus_menu_kembali_ke_daftar_menu(): void
    {
        $menu = Menu::where('nama_menu', 'Bakso Urat Jumbo')->first();

        $this->get(route('admin.menu.baru'))->assertSessionHasErrors('tempat');
        $this->get(route('admin.menu.baru', ['tempat' => $menu->tempat_makan_id]))
            ->assertRedirect(route('kelola.menu.create', [$menu->tempat_makan_id, 'dari' => 'admin']));
        $this->delete(route('kelola.menu.destroy', [$menu->tempat_makan_id, $menu]), ['dari' => 'admin'])
            ->assertRedirect(route('admin.menu.index'));
        $this->assertModelMissing($menu);
    }

    public function test_admin_menambah_dan_mengubah_akun(): void
    {
        $this->post(route('admin.pengguna.store'), ['role' => 'admin', 'name' => 'X', 'email' => 'x@uji.test', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('role');

        $this->post(route('admin.pengguna.store'), ['role' => 'pemilik_toko', 'name' => 'Bu Uji', 'email' => 'uji@uji.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.pengguna.index'));
        $user = User::where('email', 'uji@uji.test')->first();
        $sandi = $user->password;

        $this->put(route('admin.pengguna.update', $user), ['name' => 'Bu Uji Baru', 'email' => 'uji@uji.test', 'password' => '', 'role' => 'admin'])
            ->assertSessionHasNoErrors();
        $user->refresh();
        $this->assertSame('Bu Uji Baru', $user->name);
        $this->assertSame($sandi, $user->password);
        $this->assertSame('pemilik_toko', $user->role);
    }

    public function test_pesan_galat_berbahasa_indonesia(): void
    {
        $this->post(route('admin.pengguna.store'), [])->assertSessionHasErrors(['name' => 'Isi nama dulu.', 'password' => 'Isi kata sandi dulu.']);
        $this->post(route('admin.pengguna.store'), ['password' => 'abc'])->assertSessionHasErrors(['password' => 'Isi kata sandi minimal 8 huruf.']);
    }

    public function test_hapus_pemilik_tidak_menghapus_tempatnya(): void
    {
        $slamet = User::where('email', 'slamet@jajanyuk.test')->first();
        $tempat = $slamet->tempatMakan()->first();

        $this->delete(route('admin.pengguna.destroy', $slamet))->assertSessionHas('success');
        $this->assertNull($tempat->fresh()->user_id);

        $this->delete(route('admin.pengguna.destroy', $this->admin))->assertForbidden();
        $this->get(route('admin.pengguna.edit', $this->admin))->assertForbidden();
    }

    public function test_halaman_admin_tertutup_untuk_peran_lain(): void
    {
        $this->actingAs(User::where('role', 'pemilik_toko')->first());

        foreach (['/admin/dashboard', '/admin/menu', '/admin/pengguna/baru'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }
}
