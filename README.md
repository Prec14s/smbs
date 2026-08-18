# SMBS — Sistem Manajemen Bank Sampah

Aplikasi web Laravel 12 + Tailwind CSS (tema pixel hijau) + MySQL untuk mengelola
operasional bank sampah: data nasabah, setoran sampah, harga & jenis sampah,
saldo nasabah, penarikan saldo, laporan, dan manajemen user berjenjang
(Super Admin → Admin → Petugas).

## ⚠️ Catatan Penting

Source code ini dibuat lengkap secara manual mengikuti struktur & konvensi
Laravel 12. Environment pembuatan tidak memiliki akses ke Packagist, sehingga
dependency (folder `vendor/`) **belum ter-install** dan belum pernah dijalankan/
di-test langsung di sini. Ikuti langkah instalasi di bawah untuk menjalankannya
di komputer/server kamu.

## Fitur Utama

1. **Data Nasabah** — CRUD nasabah, riwayat transaksi per nasabah.
2. **Setoran Sampah** — input multi-jenis sampah per transaksi, saldo otomatis bertambah.
3. **Harga & Jenis Sampah** — kelola jenis sampah dan harga per kilogram.
4. **Saldo Nasabah** — saldo real-time, mutasi otomatis dari setoran/penarikan.
5. **Penarikan Saldo** — validasi saldo cukup, riwayat penarikan.
6. **Laporan** — rekap setoran per jenis, per nasabah, neraca periode, filter tanggal.
7. **Manajemen User (khusus Super Admin)** — tambah/ubah/hapus akun dengan role
   **Super Admin**, **Admin**, atau **Petugas**. Minimal 1 akun Super Admin selalu dijaga sistem.

## Role & Hak Akses

| Role | Akses |
|---|---|
| **Super Admin** | Semua modul + Manajemen User (bisa membuat admin, petugas, nasabah, dan super admin lain) |
| **Admin** | Semua modul operasional (nasabah, setoran, harga, penarikan, laporan) |
| **Petugas** | Input transaksi (setoran, penarikan), lihat data nasabah & laporan |
| **Nasabah** | **Portal mandiri terpisah** — hanya melihat saldo & riwayat setoran/penarikan miliknya sendiri, tidak bisa mengakses panel admin sama sekali |

> Panel admin (`/dashboard`, `/nasabah`, `/setoran`, dst) dilindungi middleware `staff`
> (Super Admin/Admin/Petugas). Portal nasabah (`/portal/dashboard`, dst) dilindungi
> middleware `nasabah_portal` dan hanya bisa diakses oleh akun ber-role Nasabah yang
> sudah ditautkan ke data nasabah. Kedua area saling redirect otomatis kalau user
> role-nya tidak sesuai, dan `/users` tetap dibatasi khusus `super_admin`.

### Menautkan Akun Login ke Nasabah

Setiap akun dengan role **Nasabah** wajib ditautkan ke satu data nasabah (kolom
`nasabah_id`, unik — satu nasabah hanya boleh punya satu akun login). Ada dua cara:

1. **Dari Manajemen User** (Super Admin) → **+ Tambah Akun** → pilih role **Nasabah** → pilih data nasabah dari dropdown.
2. **Dari halaman Detail Nasabah** → tombol **+ Buat Akun Portal** (muncul otomatis kalau nasabah tersebut belum punya akun).

## Instalasi

### 1. Prasyarat
- PHP >= 8.2 dengan ekstensi umum (mbstring, pdo_mysql, openssl, tokenizer, xml, ctype, json)
- Composer
- Node.js >= 18 & npm
- MySQL >= 8.0 (atau MariaDB)

### 2. Install dependency
```bash
composer install
npm install
```

### 3. Konfigurasi environment
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan kredensial database di `.env`:
```

```
Buat database MySQL-nya terlebih dahulu:
```sql
CREATE DATABASE smbs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Migrasi & seed data awal
```bash
php artisan migrate --seed
```
Seeder akan membuat:
- **Super Admin**: `superadmin@smbs.test` / `password`
- **Admin**: `admin@smbs.test` / `password`
- **Petugas**: `petugas@smbs.test` / `password`
- **Nasabah** (contoh, tertaut ke nasabah "Budi Santoso" / NSB00001): `nasabah@smbs.test` / `password`
- 8 jenis sampah contoh dengan harga per kg

**Ganti password default ini setelah login pertama kali.**

### 5. Build asset frontend (Tailwind)
```bash
npm run build
# atau untuk development dengan hot-reload:
npm run dev
```

### 6. Jalankan server
```bash
php artisan serve
```
Buka `http://localhost:8000`, login dengan salah satu akun di atas.

## Struktur Modul

```
app/Models/          Nasabah, JenisSampah, Setoran, SetoranDetail, Penarikan, User
app/Http/Controllers/ NasabahController, SetoranController, JenisSampahController,
                       PenarikanController, LaporanController, UserController
database/migrations/  Skema tabel nasabahs, jenis_sampahs, setorans, setoran_details, penarikans
resources/views/      Blade views tema pixel-hijau (layouts/app.blade.php sebagai master layout)
```

## Tema Tampilan

Desain elegan dengan latar terang dan aksen hijau tua yang tenang — dibuat ulang dari
tema pixel sebelumnya karena kontrasnya terlalu keras di mata.

- **Tipografi**: pasangan **Fraunces** (serif, untuk judul & angka besar) + **Plus Jakarta Sans**
  (sans-serif, untuk isi teks dan label) — dimuat dari Google Fonts.
- **Palet**: sidebar hijau tua `#14301F`, latar konten sage lembut `#F6F7F3`, kartu putih
  dengan shadow halus, aksen hijau `#1F5C43`/`#2F6F4E` untuk tombol & status aktif.
- **Komponen**: kartu bersudut membulat (`rounded-2xl`) dengan shadow tipis, border lembut
  1px (bukan border tebal), ikon garis (stroke SVG) di sidebar, badge pill untuk status/role.
- Semua didefinisikan di `resources/css/app.css` (kelas `.pixel-card`, `.btn-pixel`,
  `.input-pixel`, `.table-pixel`, `.badge-pixel`, dst — nama kelas dipertahankan dari versi
  sebelumnya agar tidak perlu mengubah setiap file view, tapi isinya sudah didesain ulang total)
  dan `tailwind.config.js`.

## Menambah Akun Super Admin Lain

Login sebagai Super Admin → menu **Manajemen User** → **+ Tambah Akun** → pilih role **Super Admin**.
Sistem mencegah penghapusan/downgrade akun jika itu adalah Super Admin terakhir yang tersisa.

## Pengembangan Selanjutnya (Saran)

- Tambahkan Laravel Breeze/Fortify jika ingin fitur reset password & verifikasi email.
- Tambahkan policy/gate granular per modul jika role Petugas perlu dibatasi lebih lanjut (mis. tidak bisa hapus data).
- Export laporan ke Excel/PDF (bisa pakai `maatwebsite/excel` dan `barryvdh/laravel-dompdf`).
- Notifikasi WhatsApp/SMS saat setoran/penarikan berhasil.




# 1. Install dependency produksi tanpa dev-tools
composer install --no-dev --optimize-autoloader

# 2. Build asset CSS/JS (Tailwind)
npm run build

# 3. Cache konfigurasi & route Laravel agar sangat cepat
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Jalankan migrasi database
php artisan migrate --force
