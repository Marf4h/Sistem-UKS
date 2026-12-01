# Sistem Manajemen UKS (Unit Kesehatan Sekolah)

Aplikasi web berbasis **Laravel 12** untuk mengelola operasional Unit Kesehatan Sekolah (UKS), mencakup pendataan siswa, inventaris obat & perlengkapan P3K, serta pencatatan riwayat kunjungan siswa dengan pengurangan stok obat otomatis.

---

## Fitur Utama

### 1. Autentikasi
- Login, Logout, dan pengaturan profil pengguna berbasis Laravel Breeze dengan antarmuka kustom bertema Sistem UKS.

### 2. Dashboard Ringkasan
- **Kartu Statistik:** Menampilkan Total Siswa, Jenis Obat & P3K, Total Kunjungan, dan Kunjungan Hari Ini.
- **Tabel Kunjungan Terbaru:** Menampilkan daftar kunjungan terkini lengkap dengan tombol pintas catat kunjungan.
- **Peringatan Stok Menipis:** Menampilkan daftar obat dengan stok $\le 5$ secara otomatis.

### 3. Manajemen Data Siswa (CRUD)
- Tambah, Edit, dan Hapus data siswa (NIS, Nama Lengkap, Kelas, Jenis Kelamin) menggunakan modal interaktif.
- Pencarian data berdasarkan NIS, nama, atau kelas.
- Pagination otomatis.

### 4. Manajemen Data Obat & P3K (CRUD)
- Tambah, Edit, dan Hapus data obat (Nama Obat, Kategori, Stok, Satuan, Gambar).
- **Upload Gambar Obat** dengan preview langsung di tabel.
- **Filter Kategori Dinamis:** Daftar kategori pada filter dan saran input (`datalist`) otomatis menyesuaikan data kategori yang tersimpan di database.
- **Pencarian** berdasarkan nama obat serta indikator warna merah untuk stok menipis ($\le 5$).

### 5. Manajemen Kunjungan UKS (CRUD)
- Pencatatan kunjungan siswa lengkap dengan waktu kunjungan, keluhan, tindakan, serta obat dan jumlah yang diberikan.
- **Integrasi Stok Otomatis:**
  - Stok obat otomatis berkurang saat kunjungan baru dicatat (dengan validasi kecukupan stok).
  - Stok obat otomatis menyesuaikan jika data kunjungan atau jumlah obat diubah.
  - Stok obat otomatis dikembalikan jika data kunjungan dihapus.
- Pencarian berdasarkan nama siswa, kelas, keluhan, atau tindakan, serta filter berdasarkan tanggal kunjungan.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+, Laravel 12
- **Frontend:** Blade Template, Tailwind CSS, Alpine.js, Vite
- **Autentikasi:** Laravel Breeze
- **Database:** MySQL
- **Environment Lokal:** Laragon

---

## Palet Warna UI

| Nama Warna | Kode Hex | Penggunaan |
| :--- | :--- | :--- |
| **Ink Black** | `#011627` | Navbar, teks utama, header tabel, tombol filter/cari |
| **Porcelain** | `#FDFFFC` | Latar belakang card, teks di atas elemen gelap |
| **Light Sea Green** | `#2EC4B6` | Aksen utama, tab aktif, tombol Tambah & Simpan |
| **Amber Glow** | `#FF9F1C` | Tombol Edit & Update |
| **Punch Red** | `#E71D36` | Tombol Hapus, peringatan stok menipis, pesan error |

---

## Struktur Database

- **`users`** — Menyimpan data akun pengguna aplikasi.
- **`siswa`** — Menyimpan data master siswa (`nis`, `nama`, `kelas`, `jenis_kelamin`).
- **`obat`** — Menyimpan data inventaris obat & P3K (`nama_obat`, `kategori`, `stok`, `satuan`, `gambar`).
- **`kunjungan`** — Menyimpan riwayat kunjungan siswa dengan relasi ke `siswa` dan `obat` (`siswa_id`, `obat_id`, `tanggal_kunjungan`, `keluhan`, `jumlah_obat`, `tindakan`).

---

## Prasyarat

Pastikan perangkat sudah terinstal:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL (Laragon / XAMPP)

---

## Cara Instalasi

1. **Clone atau ekstrak proyek** ke direktori web server lokal (misalnya `C:\laragon\www\uks_app`), lalu masuk ke folder proyek:
   ```bash
   cd uks_app
   ```

2. **Instal dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi `.env` dan generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di file `.env`:**
   Buat database kosong di MySQL (misal `uks_pplg` atau `db_uks`), lalu sesuaikan pengaturannya di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uks_pplg
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Sesuaikan `DB_PORT` jika MySQL lokal menggunakan port khusus, misalnya `3326`.)*

5. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage** agar gambar obat yang di-upload dapat tampil:
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server pengembangan** (buka 2 terminal terpisah):
   ```bash
   # Terminal 1 - Server Laravel
   php artisan serve

   # Terminal 2 - Vite (compile aset Tailwind CSS & JS)
   npm run dev
   ```

8. **Akses aplikasi** melalui browser di:
   ```text
   [http://127.0.0.1:8000](http://127.0.0.1:8000)
   ```

---

## Akun Default (Seeder)

Jika menggunakan data seeder bawaan, silakan login dengan akun berikut (atau sesuaikan dengan isi `database/seeders/DatabaseSeeder.php`):

- **Email:** `admin@uks.test`
- **Password:** `password`