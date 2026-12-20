# Modul jam operasional dan pengajuan (branch feature/jam-pengajuan-Eko)

Ditulis di atas dasar repo (main) memakai nama dan kolom yang sama dengan branch Damar dan Irsyad:
peran `customer`, `pemilik_toko`, `admin`; kolom `user_id`, `status_publikasi`, `tempat_makan_id`;
layout `layouts.app`. Tidak ada migration baru dan tidak ada perubahan pada model, karena tabel
`jam_buka` dan `pengajuan` sudah dibuat di dasar repo.

## Fitur
- Pemilik: atur jam buka, tutup, dan libur tujuh hari sekaligus. Ajukan tempat (dari Draft atau Ditolak),
  dengan syarat alamat, minimal satu menu, dan jam operasional sudah ada. Lihat status dan riwayat pengajuan
  beserta alasan penolakan.
- Admin: daftar pengajuan per status, periksa detail, setujui (tempat terbit) atau tolak dengan alasan minimal
  10 karakter. Keputusan dikunci di transaksi dan tidak bisa diproses dua kali.
- Admin: kelola pengguna (tambah, ubah, hapus akun pemilik, filter per peran). Akun admin tidak bisa diubah
  atau dihapus dari halaman ini.

## Berkas
- Controller: `Pemilik/JamBukaController`, `Pemilik/PengajuanController`, `Admin/PengajuanController`, `Admin/PenggunaController`
- Tampilan: `pemilik/jam-buka`, `pemilik/pengajuan`, `admin/pengajuan`, `admin/pengguna`
- Rute: `routes/web.php` (menggantikan dua baris NOTE feature/jam-pengajuan)
- Dashboard admin dan pemilik: hanya menambah tombol menuju halaman di atas
- Uji: `tests/Feature/JamPengajuanTest.php`

## Saat merge
`routes/web.php` dan kedua dashboard juga diubah di branch lain, jadi kemungkinan ada konflik kecil.
Pertahankan kedua sisi.
Untuk pengajuan dari tombol "Keluarkan dari Draft" milik branch tempat-makan (`updateStatus`), alur resmi
ada di halaman Pengajuan karena membuat catatan pengajuan.
