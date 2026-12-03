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

![ERD PawStay](docs/erd.png)

Screenshot halaman aplikasi tersedia di folder [`docs/screenshots`](docs/screenshots).

## Cara Menjalankan

Prasyarat: PHP 8.2+, Composer, Node.js + npm, MySQL (disarankan Laragon).

```bash
# 1. Clone repository
git clone https://github.com/Bujanking1660/pawstay.git
cd pawstay
git checkout dev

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
| Rizkya Gusnaldy Kalia | 10124190 | IF - 5 | Setup Laravel + auth (Laravel UI), perbaikan test, Gate `admin`, layout Blade/Bootstrap, CRUD Pemilik & Kucing |
| Nitto Novero | 10124183 | IF - 5 | Migration/model paket layanan & penitipan, seeder, CRUD Paket Layanan & Penitipan, Dashboard, README |

## Status Pengembangan

- [x] Fase 1 – Setup Laravel, Laravel UI (Bootstrap), database, auth
- [x] Fase 2 – Migration, model, dan seeder
- [x] Fase 3 – Gate `admin`, layout utama, partial, dan validasi Bahasa Indonesia
- [x] Fase 4 – CRUD Pemilik
- [x] Fase 5 – CRUD Kucing
- [x] Fase 6 – CRUD Paket Layanan
- [x] Fase 7 – CRUD Penitipan
- [ ] Fase 7b (opsional) – Foto kucing
- [x] Fase 8 – Dashboard
- [x] Fase 9 – Pengujian dan perapian
- [ ] Fase 10 – Dokumentasi akhir (ERD, screenshot, tes clone bersih)

## Panduan Lanjutan untuk Anggota 2 (Nitto)

> **Prasyarat:** branch `dev` sudah berisi pekerjaan Fase 1–5. Jalankan `git pull origin dev` sebelum mulai.
>
> Bagian ini adalah instruksi kerja untuk AI agent di laptop Nitto.
> Status terakhir: Fase 1–9 selesai, `php artisan test` = **49 passed (164 assertions)**.

### Kondisi proyek saat ini

- Auth Laravel UI + Bootstrap; login memakai **email**.
- Gate `admin` ada di `app/Providers/AppServiceProvider.php`.
- Layout, partial flash/error, dan `lang/id` sudah tersedia.
- CRUD **Pemilik** dan **Kucing** sudah selesai.
- Migration, model, dan seeder untuk **Paket Layanan** & **Penitipan** sudah tersedia.
- Data seeder: 2 user, 3 paket, 3 pemilik, 4 kucing, 4 penitipan.

Akun demo:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@pawstay.test` | `password` |
| Petugas | `petugas@pawstay.test` | `password` |

### Verifikasi awal di laptop Nitto

```bash
git clone https://github.com/Bujanking1660/pawstay.git pawstay
cd pawstay
git checkout dev

composer install
npm install
cp .env.example .env
php artisan key:generate
# atur DB_DATABASE=pawstay di .env, lalu:
php artisan migrate:fresh --seed
npm run build
php artisan test
```

Harus **27 passed**. Jangan lanjut jika test gagal.

### Pola kode yang wajib diikuti

- Controller: `Route::resource(...)->except(['show', 'destroy'])` + route `DELETE` terpisah dengan `middleware('can:admin')`.
- View: partial `_form`, `old()`, error per field, `@csrf`, `@method`, flash `success`/`error`.
- Pagination memakai Bootstrap (`Paginator::useBootstrapFive()` sudah aktif).
- Semua teks UI Bahasa Indonesia. Pesan validasi ada di `lang/id/validation.php`.
- Menu navbar otomatis muncul jika route sudah ada (`Route::has`); menu **Paket** hanya untuk admin.
- Jangan menambah library baru, jangan memakai Tailwind, jangan commit `.env`.

### Tugas 1 — Fase 6: CRUD Paket Layanan (khusus admin)

File:
- `app/Http/Controllers/PaketLayananController.php`
- `resources/views/paket-layanan/{index,create,edit,_form}.blade.php`
- `routes/web.php`

Route:

```php
Route::middleware('can:admin')->group(function () {
    Route::resource('paket-layanan', PaketLayananController::class)
        ->parameters(['paket-layanan' => 'paket'])
        ->except(['show', 'destroy']);

    Route::delete('paket-layanan/{paket}', [PaketLayananController::class, 'destroy'])
        ->name('paket-layanan.destroy');
});
```

Validasi:
- `nama`: required, `Rule::unique('paket_layanan', 'nama')->ignore($paket->id)` saat update.
- `harga_per_hari`: required, integer, min 1.
- `fasilitas`: nullable.

Hapus paket harus ditolak jika sudah dipakai penitipan.

Selesai jika:
- Petugas mendapat **403** di semua route paket.
- Admin bisa tambah/ubah/hapus.
- Menu **Paket** muncul hanya untuk admin.
- Test: admin CRUD, petugas 403, unique saat update, hapus paket terpakai gagal.

### Tugas 2 — Fase 7: CRUD Penitipan

File:
- `app/Http/Controllers/PenitipanController.php`
- `resources/views/penitipan/{index,create,edit,_form}.blade.php`
- `routes/web.php`

Validasi:
- `kucing_id`, `paket_layanan_id`: required, exists.
- `tanggal_masuk`: required, date.
- `tanggal_keluar`: required, date, `after_or_equal:tanggal_masuk`.
- `status`: required, in `dititipkan,selesai,dibatalkan`.
- `catatan`: nullable.

Total biaya **tidak diinput user**. Tambahkan method di model `Penitipan`:

```php
public function hitungTotalBiaya(): int
{
    $lama = max(1, $this->tanggal_masuk->diffInDays($this->tanggal_keluar));
    return $lama * $this->paketLayanan->harga_per_hari;
}
```

Hitung di `store` dan hitung ulang di `update`.

Index:
- Kolom: kucing, pemilik, paket, tanggal masuk/keluar, total, status.
- Pencarian nama kucing / pemilik.
- Filter status.
- Pagination 10.

Selesai jika total sesuai hitungan manual dan berubah benar saat update.

### Tugas 3 — Fase 8: Dashboard

File: `app/Http/Controllers/HomeController.php`, `resources/views/home.blade.php`.

Tampilkan:
- Jumlah kucing sedang dititipkan (`status = dititipkan`).
- Jumlah penitipan selesai.
- Total pemilik.
- Daftar penitipan aktif, urut tanggal keluar terdekat, maksimal 5–10 baris.

### Tugas 4 — Fase 10: Dokumentasi

- Lengkapi NIM & Kelas anggota.
- Buat ERD → `docs/erd.png`.
- Screenshot semua halaman.
- Pastikan `.env` tidak masuk repo.
- Tes clone bersih: `composer install`, `npm install`, `migrate --seed`, `npm run build`, `php artisan test`.

### Tugas 5 (opsional) — Fase 7b: Foto kucing

Kerjakan hanya jika Fase 6–8 selesai dan waktu cukup. Jika tidak, lewati.

### Fase 9 — Pengujian bersama

- Akses tanpa login → redirect ke login.
- Petugas tidak bisa hapus data dan tidak bisa membuka menu Paket.
- Validasi semua form.
- Form tanpa `@csrf` → 419.
- Hapus data berelasi tidak boleh crash.
- `php artisan test` harus hijau.

## Catatan

- File `.env` tidak disertakan di repository. Gunakan `.env.example` sebagai acuan.
