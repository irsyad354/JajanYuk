<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /** Akun demo, semua dengan kata sandi "password". */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@jajanyuk.test'], ['name' => 'Admin JajanYuk', 'password' => 'password', 'role' => 'admin']);
        User::firstOrCreate(['email' => 'mahasiswa@jajanyuk.test'], ['name' => 'Mahasiswa Contoh', 'password' => 'password', 'role' => 'customer']);

        foreach ([
            'Nasi' => 'nasi', 'Mie' => 'mie', 'Ayam' => 'ayam', 'Soto dan Bakso' => 'soto',
            'Sate' => 'sate', 'Seafood' => 'seafood', 'Camilan' => 'camilan', 'Minuman' => 'minuman',
        ] as $nama => $gambar) {
            Kategori::firstOrCreate(['slug' => Str::slug($nama)], ['nama' => $nama, 'icon' => $gambar]);
        }

        $this->call(WarungSeeder::class);
    }
}
