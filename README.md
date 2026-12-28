# JajanYuk – Website Rekomendasi Tempat Makan di Sekitar UMS

> *"Temukan Makanan Favoritmu, Yuk!"*

Platform web untuk menemukan tempat makan dalam radius ±3 km dari Universitas Muhammadiyah Surakarta (Pabelan, Gonilan, Kartasura, Mendungan): menu, harga, foto, jam buka, dan tautan Google Maps dalam satu tempat.

## Teknologi

- **Laravel 13** (PHP 8.4 atau lebih baru, diuji dengan PHP 8.5)
- **Blade** + **Tailwind CSS v4** (lewat `laravel-vite-plugin`), font Baloo 2 (judul) dan Plus Jakarta Sans (isi) (dipasang sendiri di `resources/fonts`), ikon Font Awesome 6
- **MySQL 8** untuk lokal (Laragon/XAMPP), **SQLite** untuk preview Figma Make dan tes
- PHPUnit untuk feature/unit test

Tampilan: peta di belakang, daftar di depannya. Dasar putih dan merah `#C8201F`, kuning `#FFC629` untuk pilihan aktif, dan tiap warung punya satu dari lima warna yang sama di kartu, pin, serta halaman detailnya. Alasan tiap pilihan ada di `docs/DESIGN.md`.

## Fitur

**Pengunjung (tanpa login)**
- Daftar tempat Terbit (12 per halaman) dengan foto utama, rentang harga, kategori, status Buka/Tutup (WIB), dan rating.
- Pencarian nama tempat atau menu, filter kategori (lebih dari satu) dan harga min/maks per menu, urutan (terbaru, termurah, A–Z). Semua filter tersimpan di URL.
- **Halaman awal** (`/`): pilihan makanan yang berputar, pencarian, dan warung yang sedang buka.
- **Peta** (`/peta`, Leaflet + OpenStreetMap, tanpa API key): pencarian, kategori, dan "Uangmu berapa?" langsung menyaring daftar dan pin tanpa memuat ulang halaman. Di laptop daftar ada di samping peta, di HP daftar naik menutupi peta.
- Tanpa JavaScript, filter tetap bekerja lewat tombol biasa.
- Detail tempat: galeri, peta mini dengan pin, tombol **Rute dari lokasi saya**, **Buka di Google Maps**, dan **Buka di Peta JajanYuk**, deskripsi, alamat, jam per hari, menu per kategori ("Rp 12.000"), tanggal menu diperbarui, dan WhatsApp.

**Customer**: daftar/masuk, beri atau ubah rating 1–5 per menu (satu rating aktif per menu), riwayat rating.

**Pemilik toko**
- Daftar/masuk, kelola banyak tempat.
- Form data tempat + jam buka 7 hari (boleh disimpan sebagai draf), validasi tautan Google Maps, dan **titik lokasi** (klik peta, geser pin, atau tempel koordinat dari Google Maps).
- Unggah foto tempat (maks 5) dan makanan (maks 10): JPG/PNG ≤ 2 MB, dengan pratinjau, progres, dan galat per file.
- Kelola menu dan harga. Setelah terbit, perubahan langsung tayang. Menu terakhir tempat yang terbit tidak bisa dihapus.
- Checklist kelengkapan, kirim untuk diperiksa, tarik pengajuan, kirim ulang setelah ditolak, dan riwayat pengajuan.

**Admin**
- Ringkasan: antrean, status tempat, data yang perlu dilengkapi, menu per kategori, dan kejadian terbaru.
- Kelola semua menu (cari, saring, tandai habis, tambah, ubah, hapus) dan akun pemilik atau customer (tambah, ubah, hapus). Akun admin tidak bisa diubah dari situs.
- Antrean pengajuan (terlama dulu), pratinjau persis tampilan publik, setujui atau tolak dengan alasan (minimal 10 karakter). Keputusan dikunci sehingga admin kedua melihat "sudah diproses".
- Kelola semua tempat: input data awal tanpa pemilik, tetapkan pemilik, terbitkan langsung, sembunyikan atau terbitkan kembali, dan hapus (dengan konfirmasi).
- Kelola kategori (kategori yang masih dipakai tidak bisa dihapus), moderasi rating.

**Keamanan**: password di-hash, pembatasan login 5× per 15 menit, pesan galat umum, sesi 7 hari, Policy kepemilikan data, halaman 403/404/419/429/500 yang ramah. Isian form panjang disimpan di perangkat agar tidak hilang saat sesi habis.

### Keputusan atas Open Questions PRD

| OQ | Keputusan |
| --- | --- |
| 2 | Filter harga per menu. Pencarian mencakup nama tempat dan menu. Urutan default: terbaru terbit. |
| 3 | Kategori melekat pada menu. |
| 5 | Admin menetapkan pemilik untuk tempat data awal. |
| 6 | Satu pemilik boleh memiliki banyak tempat. |
| 7 | Setelah terbit, semua perubahan pemilik langsung tayang. |
| 8 | Saat Menunggu data dikunci. Pemilik bisa menarik pengajuan (kembali ke Draf). |
| 9 | Syarat kirim: nama, alamat, tautan Maps valid, jam 7 hari, ≥1 foto tempat, ≥1 menu. |
| 10 | Tanpa verifikasi email. Lupa kata sandi lewat tautan email, atau admin yang menggantinya. |
| 11 | Satu rentang jam per hari. Jam tutup < jam buka berarti buka lewat tengah malam. |
| 13 | Nomor WhatsApp opsional. |
| 4 | Koordinat (latitude/longitude) diisi pemilik atau admin lewat pemilih titik di form. Radius 3 km hanya ditandai di peta, tidak memblokir penyimpanan. |

## Menjalankan secara lokal (MySQL)

```bash
composer install
pnpm install            # atau: npm install
cp .env.example .env    # PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Buat database:

```sql
CREATE DATABASE IF NOT EXISTS jajanyuk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `DB_*` di `.env`, lalu isi database dengan **salah satu** cara:

- **Migrasi + seeder** (disarankan): `php artisan migrate:fresh --seed`
- **Impor file SQL**: buka phpMyAdmin → database `jajanyuk` → *Import* → pilih `database/jajanyuk.sql`
  (atau `mysql -u root jajanyuk < database/jajanyuk.sql`). Isinya sama dengan hasil migrasi + seeder,
  termasuk tabel `migrations`, jadi `php artisan migrate` setelahnya tidak mengubah apa pun.
  File ini menghapus (DROP) lalu membuat ulang tabel, sehingga aman dipakai untuk mengganti database lama dari versi awal proyek.

Jika skema atau seeder berubah, perbarui `database/jajanyuk.sql` dengan menjalankan `php artisan migrate:fresh --seed`
lalu ekspor ulang dari phpMyAdmin.

Lanjutkan dengan:

```bash
php artisan storage:link
pnpm run build          # atau `pnpm run dev` saat mengembangkan
php artisan serve
```

Buka `http://localhost:8000`.

## Data awal dan akun

`php artisan migrate:fresh --seed` mengisi 15 tempat dari daftar kelompok dan outlet kedua ABB dengan 494 menu, semuanya terbit. 432 menu diketik dari foto papan menu, 6 menu Pak Ndut Kare dicatat langsung, 35 menu ABB 2 disalin dari ABB 1, 21 sisanya (Lightspace, Umayumcha) dari internet. Alamat dan jam buka dikumpulkan dari internet dan Google Maps pada 26 dan 27 Desember 2026, periksa lagi sebelum dipakai sungguhan.

Seeder mengambil titik peta dari tautan Google Maps tiap tempat, perlu internet. Titik yang masih kosong bisa diisi dengan:

```bash
php artisan tempat:ambil-titik
```

Tautan yang tidak memuat titik akan ditanyakan satu per satu, tempel angka yang disalin dari Google Maps. 15 foto tempat ada di `database/seeders/foto` dan disalin ke penyimpanan publik saat seeder jalan. Yang belum punya foto (Flavfour) muncul di dashboard admin sebagai "Data yang perlu dilengkapi".

Semua akun memakai kata sandi `password`. Ganti sebelum dipakai sungguhan.

| Peran | Email |
| --- | --- |
| Admin | `admin@jajanyuk.test` |
| Pemilik Mas Itong dan Flavfour | `pemilik@jajanyuk.test` |
| Pemilik Spesial Soto Boyolali (SSB) Hj. Hesti | `pemilik1@jajanyuk.test` |
| Pemilik Lightspace Coffee & Eatery | `pemilik2@jajanyuk.test` |
| Pemilik ABB 1 dan ABB 2 | `pemilik3@jajanyuk.test` |
| Pemilik Mie Ayam Roman | `pemilik4@jajanyuk.test` |
| Pemilik Warung Jepun | `pemilik5@jajanyuk.test` |
| Pemilik Preksu Ayam Geprek dan Susu UMS | `pemilik6@jajanyuk.test` |
| Pemilik WM Pak Ndut Kare | `pemilik7@jajanyuk.test` |
| Pemilik Namdwa Headquarters | `pemilik8@jajanyuk.test` |
| Pemilik Mie Oilin | `pemilik9@jajanyuk.test` |
| Pemilik Captain Chicken | `pemilik10@jajanyuk.test` |
| Pemilik Umayumcha UMS | `pemilik11@jajanyuk.test` |
| Pemilik We Cook Noodle UMS | `pemilik12@jajanyuk.test` |
| Pemilik Mie Kalia UMS | `pemilik13@jajanyuk.test` |
| Customer | `mahasiswa@jajanyuk.test` |

`DataContohSeeder` berisi data karangan dan hanya dipakai tes otomatis. `database/jajanyuk.sql` adalah ekspor data awal ini (16 tempat, 27 Desember 2026). Mengimpornya menghapus isi database yang dituju.

**Lupa kata sandi:** selama `MAIL_MAILER=log`, emailnya tidak benar-benar terkirim. Tautannya ada di bagian bawah `storage/logs/laravel.log`. Isi `MAIL_*` di `.env` dengan akun SMTP jika ingin mengirim email sungguhan.

## Tes

```bash
php artisan test
```

Mencakup filter dan pencarian, 404 untuk tempat non-Terbit, akses per peran, alur draf → tolak → ajukan ulang → setujui, keputusan ganda, validasi harga dan foto, aturan menu terakhir dan kategori, rating unik, serta perhitungan jam buka.

## Struktur penting

```
app/Http/Controllers/
  HomeController.php          # beranda + detail publik
  AuthController.php          # login/registrasi 3 peran
  Kelola/                     # tempat, foto, menu (pemilik & admin)
  Pemilik/PengajuanController # kirim / tarik pengajuan
  Admin/                      # pengajuan, tempat, kategori, pengguna, rating
app/Policies/TempatMakanPolicy.php
app/Support/JamOperasional.php
app/Support/Kampus.php        # titik pusat UMS + hitung jarak
resources/js/peta.js          # peta Leaflet (dimuat hanya di halaman yang butuh)
resources/js/beranda.js       # filter langsung di beranda
public/images/piring/         # gambar piring per kategori
resources/views/              # layouts, components, home, tempat, kelola, admin, errors
```
