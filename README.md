# PawStay – Sistem Manajemen Penitipan Kucing

Aplikasi web berbasis Laravel untuk membantu petugas penitipan kucing mengelola data pemilik, kucing, paket layanan, dan transaksi penitipan.

> Tugas Pengganti UTS – Pembuatan Aplikasi Web Menggunakan Laravel

## Deskripsi

Pencatatan penitipan kucing secara manual (buku atau chat) rawan hilang, sulit dicari, dan perhitungan biayanya bisa salah. PawStay memusatkan data tersebut sehingga petugas dapat melihat kucing yang sedang dititipkan, jadwal jemput, catatan kesehatan, dan total biaya secara otomatis.

## Fitur Utama

- **Authentication**: login/logout petugas (Laravel UI + Bootstrap). Halaman data hanya dapat diakses setelah login.
- **CRUD 4 tabel**: Pemilik, Kucing, Paket Layanan, Penitipan.
- **Perhitungan otomatis** total biaya penitipan (lama menginap × harga paket per hari).
- **Validasi form** pada semua form tambah/ubah, dengan pesan error dan data lama tetap terisi.
- **Authorization berbasis role**: `admin` dan `petugas`. Hanya admin yang dapat menghapus data dan mengelola paket layanan.
- **Dashboard** ringkasan: jumlah kucing yang sedang dititipkan, penitipan selesai, dan total pemilik.
- **Pencarian** pada daftar kucing dan penitipan.
- **Upload foto kucing** (disimpan sebagai file lokal, database hanya menyimpan path). *Fitur opsional.*
- **Keamanan dasar**: proteksi CSRF pada semua form, password ter-hash, proteksi mass assignment.

## Teknologi

- PHP 8.2+ dan Laravel
- Laravel UI (auth scaffolding) untuk authentication
- Blade Template
- Bootstrap 5 (via Vite)
- MySQL (Laragon/XAMPP)
- Eloquent ORM, Migration, Seeder

## Struktur Database

| Tabel | Keterangan | Relasi |
|---|---|---|
| `users` | akun petugas/admin (kolom `role`) | – |
| `pemilik` | data pemilik kucing | hasMany `kucing` |
| `kucing` | data kucing | belongsTo `pemilik`, hasMany `penitipan` |
| `paket_layanan` | jenis paket dan harga per hari | hasMany `penitipan` |
| `penitipan` | transaksi penitipan | belongsTo `kucing`, belongsTo `paket_layanan` |

(Tambahkan gambar ERD di sini: `docs/erd.png`)

## Cara Menjalankan

Prasyarat: PHP 8.2+, Composer, Node.js + npm, MySQL (disarankan Laragon).

```bash
# 1. Clone repository
git clone <URL_REPOSITORY>
cd pawstay

# 2. Install dependency
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate

# 4. Buat database kosong (mis. pawstay) lalu isi di .env:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=pawstay
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Migrasi dan seeder
php artisan migrate --seed
php artisan storage:link   # hanya jika fitur foto kucing dipakai

# 6. Jalankan aplikasi (dua terminal)
npm run dev
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Demo (dari Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@pawstay.test | password |
| Petugas | petugas@pawstay.test | password |

> Akun ini hanya untuk demo lokal. Jangan dipakai di lingkungan produksi.

## Anggota Kelompok

| Nama | NIM | Kelas | Kontribusi |
|---|---|---|---|
| (Anggota 1) | (NIM) | (Kelas) | Setup Laravel + auth (Laravel UI), CRUD Pemilik & Kucing, role/authorization |
| (Anggota 2) | (NIM) | (Kelas) | CRUD Paket Layanan & Penitipan, layout Blade/Bootstrap, seeder, README |

## Catatan

- File `.env` tidak disertakan di repository. Gunakan `.env.example` sebagai acuan.
# pawstay
