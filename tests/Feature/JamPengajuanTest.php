<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JamPengajuanTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role, string $email): User
    {
        return User::create(['name' => ucfirst($role), 'email' => $email, 'password' => 'password123', 'role' => $role]);
    }

    private function tempat(User $pemilik, string $status = 'draft'): TempatMakan
    {
        return TempatMakan::create([
            'user_id' => $pemilik->id,
            'nama' => 'Warung Uji',
            'slug' => 'warung-uji-' . uniqid(),
            'alamat' => 'Jl. Uji No. 1, Pabelan',
            'status_publikasi' => $status,
        ]);
    }

    private function lengkapi(TempatMakan $tempat): void
    {
        $kategori = Kategori::create(['nama' => 'Nasi', 'slug' => 'nasi']);
        Menu::create(['tempat_makan_id' => $tempat->id, 'kategori_id' => $kategori->id, 'nama_menu' => 'Nasi Uji', 'harga' => 10000]);
        $tempat->jamBuka()->create(['hari' => 'Senin', 'jam_buka' => '08:00', 'jam_tutup' => '20:00', 'is_libur' => false]);
    }

    public function test_pemilik_menyimpan_jam_operasional_satu_minggu(): void
    {
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik);

        $jam = [];
        foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari) {
            $jam[$hari] = ['jam_buka' => '08:00', 'jam_tutup' => '21:00'];
        }
        $jam['Minggu'] = ['is_libur' => '1'];

        $this->actingAs($pemilik)
            ->put(route('pemilik.jam-buka.update', $tempat), ['jam' => $jam])
            ->assertRedirect(route('pemilik.pengajuan.index'));

        $this->assertSame(7, $tempat->jamBuka()->count());
        $this->assertTrue((bool) $tempat->jamBuka()->where('hari', 'Minggu')->first()->is_libur);
    }

    public function test_jam_tutup_harus_setelah_jam_buka(): void
    {
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik);

        $jam = [];
        foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari) {
            $jam[$hari] = ['jam_buka' => '08:00', 'jam_tutup' => '21:00'];
        }
        $jam['Senin']['jam_tutup'] = '07:00';

        $this->actingAs($pemilik)
            ->put(route('pemilik.jam-buka.update', $tempat), ['jam' => $jam])
            ->assertSessionHasErrors('jam.Senin.jam_tutup');
    }

    public function test_pemilik_lain_tidak_bisa_mengatur_jam_tempat_orang(): void
    {
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $lain = $this->akun('pemilik_toko', 'lain@uji.test');
        $tempat = $this->tempat($pemilik);

        $this->actingAs($lain)->get(route('pemilik.jam-buka.edit', $tempat))->assertForbidden();
    }

    public function test_pengajuan_ditolak_jika_data_belum_lengkap(): void
    {
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik);

        $this->actingAs($pemilik)->post(route('pemilik.pengajuan.store', $tempat))->assertSessionHas('warning');

        $this->assertSame(0, Pengajuan::count());
        $this->assertSame('draft', $tempat->fresh()->status_publikasi);
    }

    public function test_pemilik_mengajukan_tempat_yang_lengkap(): void
    {
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik);
        $this->lengkapi($tempat);

        $this->actingAs($pemilik)->post(route('pemilik.pengajuan.store', $tempat), ['catatan_pemilik' => 'Mohon diperiksa'])->assertSessionHas('success');

        $this->assertSame('menunggu_verifikasi', $tempat->fresh()->status_publikasi);
        $this->assertSame('menunggu', Pengajuan::first()->status);
    }

    public function test_admin_menyetujui_pengajuan_dan_tempat_terbit(): void
    {
        $admin = $this->akun('admin', 'a@uji.test');
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik, 'menunggu_verifikasi');
        $pengajuan = Pengajuan::create(['tempat_makan_id' => $tempat->id, 'user_id' => $pemilik->id, 'status' => 'menunggu']);

        $this->actingAs($admin)->post(route('admin.pengajuan.setujui', $pengajuan))->assertSessionHas('success');

        $this->assertSame('terbit', $tempat->fresh()->status_publikasi);
        $this->assertSame('disetujui', $pengajuan->fresh()->status);
        $this->assertSame($admin->id, $pengajuan->fresh()->diverifikasi_oleh);
    }

    public function test_penolakan_wajib_beralasan_lalu_pemilik_bisa_melihatnya(): void
    {
        $admin = $this->akun('admin', 'a@uji.test');
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik, 'menunggu_verifikasi');
        $pengajuan = Pengajuan::create(['tempat_makan_id' => $tempat->id, 'user_id' => $pemilik->id, 'status' => 'menunggu']);

        $this->actingAs($admin)->post(route('admin.pengajuan.tolak', $pengajuan), ['catatan_admin' => ''])->assertSessionHasErrors('catatan_admin');

        $this->actingAs($admin)->post(route('admin.pengajuan.tolak', $pengajuan), ['catatan_admin' => 'Foto dan alamat belum jelas.'])->assertSessionHas('success');

        $this->assertSame('ditolak', $tempat->fresh()->status_publikasi);

        $this->actingAs($pemilik)->get(route('pemilik.pengajuan.index'))->assertSee('Foto dan alamat belum jelas.');
    }

    public function test_pengajuan_yang_sudah_diproses_tidak_bisa_diputuskan_ulang(): void
    {
        $admin = $this->akun('admin', 'a@uji.test');
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $tempat = $this->tempat($pemilik, 'terbit');
        $pengajuan = Pengajuan::create(['tempat_makan_id' => $tempat->id, 'user_id' => $pemilik->id, 'status' => 'disetujui']);

        $this->actingAs($admin)->post(route('admin.pengajuan.tolak', $pengajuan), ['catatan_admin' => 'Alasan yang cukup panjang.'])->assertSessionHas('warning');

        $this->assertSame('terbit', $tempat->fresh()->status_publikasi);
    }

    public function test_halaman_admin_tidak_bisa_dibuka_pemilik_atau_customer(): void
    {
        $pemilik = $this->akun('pemilik_toko', 'p@uji.test');
        $customer = $this->akun('customer', 'c@uji.test');

        $this->actingAs($pemilik)->get(route('admin.pengajuan.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.pengguna.index'))->assertForbidden();
    }

    public function test_admin_membuat_dan_menghapus_akun_pemilik(): void
    {
        $admin = $this->akun('admin', 'a@uji.test');

        $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Pemilik Baru',
            'email' => 'baru@uji.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.pengguna.index'));

        $baru = User::where('email', 'baru@uji.test')->first();
        $this->assertSame('pemilik_toko', $baru->role);

        $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $baru))->assertRedirect();
        $this->assertNull(User::where('email', 'baru@uji.test')->first());
    }

    public function test_akun_admin_tidak_bisa_dihapus(): void
    {
        $admin = $this->akun('admin', 'a@uji.test');
        $admin2 = $this->akun('admin', 'a2@uji.test');

        $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $admin2))->assertForbidden();
    }
}
