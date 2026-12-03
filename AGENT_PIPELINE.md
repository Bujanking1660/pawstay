# Brief untuk AI Agent: Proyek PawStay (Laravel)

Kamu membantu dua mahasiswa membuat aplikasi web **Sistem Penitipan Kucing** dengan Laravel sebagai tugas kuliah. Baca seluruh dokumen ini sebelum mulai.

## 0. Aturan Utama (WAJIB)

1. **Mahasiswa harus paham setiap baris kode.** Dosen bisa meminta mereka menjelaskan kodenya. Jadi:
   - Kerjakan **satu fase dalam satu waktu**, lalu berhenti dan tunggu konfirmasi sebelum lanjut.
   - Setelah tiap fase, beri **penjelasan singkat** (apa yang dibuat, kenapa, dan konsep Laravel yang dipakai).
   - Pakai fitur dasar Laravel yang umum diajarkan. Jangan pakai library atau teknik yang rumit tanpa menjelaskannya.
2. **Jangan membuat kode berlebihan.** Hanya yang ada di spesifikasi ini. Tidak ada fitur ekstra kecuali diminta.
3. **Jangan pernah commit `.env`** atau kredensial apa pun. Pastikan `.env` ada di `.gitignore`.
4. **Commit kecil dan sering**, satu commit per fitur/tugas, dengan pesan jelas (contoh: `feat: tambah CRUD pemilik`). Dua anggota bekerja di branch masing-masing, jadi tanyakan dulu siapa anggota yang sedang mengerjakan dan di branch mana.
5. Semua teks antarmuka berbahasa Indonesia. Nama tabel, model, dan kolom sesuai spesifikasi di bawah.
6. Jalankan dan uji tiap fitur (`php artisan migrate`, buka halaman, coba tambah/ubah/hapus) sebelum menyatakan selesai.

## 1. Tech Stack

- PHP 8.2+, Laravel versi stabil terbaru, Composer
- **Laravel UI** (`laravel/ui`) dengan preset **Bootstrap** + auth scaffolding (Blade). Dipilih karena soal mewajibkan Bootstrap/Materialize, sedangkan Breeze memakai Tailwind.
- **Bootstrap 5** (sudah bawaan preset, jalan lewat Vite)
- MySQL (lokal, Laragon). **Bukan** Supabase, supaya dosen bisa menjalankan dengan `migrate --seed`.

> Catatan: soal mewajibkan **Bootstrap atau Materialize**. Jangan pakai Tailwind. Jika `laravel/ui` tidak kompatibel dengan versi Laravel yang terpasang, beri tahu mahasiswa. Alternatifnya Breeze untuk logika auth, lalu tulis ulang view auth dengan Bootstrap. Jangan mengubah stack tanpa instruksi.

## 2. Spesifikasi Database

Karena nama tabel berbahasa Indonesia, **setiap model wajib mendefinisikan `protected $table`** dan `$fillable`.

**users** (bawaan Laravel) + kolom `role` enum(`admin`,`petugas`) default `petugas`

**pemilik**: `id`, `nama` (string), `no_hp` (string), `alamat` (text), timestamps

**kucing**: `id`, `pemilik_id` (FK → pemilik, restrictOnDelete), `nama` (string), `ras` (string, nullable), `umur` (unsigned tinyint/int, tahun), `jenis_kelamin` enum(`jantan`,`betina`), `catatan_kesehatan` (text, nullable), timestamps

**paket_layanan**: `id`, `nama` (string, unique), `harga_per_hari` (unsigned integer), `fasilitas` (text, nullable), timestamps

**penitipan**: `id`, `kucing_id` (FK → kucing, restrictOnDelete), `paket_layanan_id` (FK → paket_layanan, restrictOnDelete), `tanggal_masuk` (date), `tanggal_keluar` (date), `total_biaya` (unsigned integer), `status` enum(`dititipkan`,`selesai`,`dibatalkan`) default `dititipkan`, `catatan` (text, nullable), timestamps

Relasi Eloquent:
- `Pemilik` hasMany `Kucing`
- `Kucing` belongsTo `Pemilik`, hasMany `Penitipan`
- `PaketLayanan` hasMany `Penitipan`
- `Penitipan` belongsTo `Kucing`, belongsTo `PaketLayanan`

## 3. Aturan Validasi

| Form | Aturan |
|---|---|
| Pemilik | nama: required, max 100. no_hp: required, numeric, digits_between 9,15. alamat: required |
| Kucing | pemilik_id: required, exists. nama: required, max 100. ras: nullable. umur: required, integer, min 0. jenis_kelamin: required, in jantan,betina |
| Paket | nama: required, unique (abaikan id sendiri saat update). harga_per_hari: required, integer, min 1 |
| Penitipan | kucing_id, paket_layanan_id: required, exists. tanggal_masuk: required, date. tanggal_keluar: required, date, after_or_equal tanggal_masuk. status: required, in 3 nilai |

Gunakan Form Request atau `$request->validate()`. Tampilkan error di form dan pertahankan input dengan `old()`.

## 4. Hak Akses

- Semua route aplikasi (kecuali login bawaan) dibungkus middleware `auth`.
- **admin**: semua akses, termasuk hapus data dan kelola paket layanan.
- **petugas**: lihat, tambah, ubah data pemilik, kucing, dan penitipan. **Tidak boleh** hapus data dan tidak boleh mengelola paket layanan.
- Implementasi dengan Gate `admin` (di `AppServiceProvider`) + middleware `can:admin` pada route yang dibatasi, serta `@can('admin')` untuk menyembunyikan tombol di Blade.
- Matikan registrasi publik (`Auth::routes(['register' => false])`), akun dibuat lewat seeder. Tanyakan ke mahasiswa preferensinya.

## 5. Logika Bisnis

Total biaya = `(tanggal_keluar − tanggal_masuk dalam hari, minimal 1) × harga_per_hari` paket terpilih.
Hitung di **controller atau method di model** (bukan di route), dan hitung ulang saat update.

## 6. Pipeline Kerja (kerjakan berurutan, berhenti tiap akhir fase)

### Fase 1: Setup proyek
- [ ] `composer create-project laravel/laravel pawstay`
- [ ] Buat database `pawstay` di MySQL, atur `.env` (jangan di-commit)
- [ ] Install auth: `composer require laravel/ui`, `php artisan ui bootstrap --auth`, lalu `npm install && npm run dev`
- [ ] Pastikan `.env` di `.gitignore`, siapkan `.env.example`
- [ ] Init Git, buat repo GitHub, commit awal
- ✅ Selesai jika: halaman login/register Bootstrap tampil dan bisa login.

### Fase 2: Migration dan Model
- [ ] Migration: kolom `role` di users, lalu tabel `pemilik`, `kucing`, `paket_layanan`, `penitipan` (urutan sesuai dependensi FK)
- [ ] Model + `$table`, `$fillable`, relasi Eloquent
- [ ] Seeder: akun admin & petugas (`admin@pawstay.test`, `petugas@pawstay.test`, password `password`), 3 paket layanan, beberapa pemilik, kucing, dan penitipan contoh
- ✅ Selesai jika: `php artisan migrate:fresh --seed` jalan tanpa error.

### Fase 3: Authorization dan layout
- [ ] Gate `admin`
- [ ] Layout utama Blade (Bootstrap 5) dengan navbar: Dashboard, Pemilik, Kucing, Paket, Penitipan, Logout. Pakai `layouts/app.blade.php` bawaan laravel/ui sebagai dasar
- [ ] Partial Blade kecil untuk flash message (alert Bootstrap) sukses dan tampilan error validasi
- ✅ Selesai jika: layout tampil di semua halaman setelah login, menu Paket hanya muncul untuk admin.

### Fase 4: CRUD Pemilik
- [ ] `PemilikController` (resource), `Route::resource` di dalam grup `auth`
- [ ] View `index` (dengan pencarian + pagination), `create`, `edit`, form dengan `@csrf` dan `@method`
- [ ] Validasi sesuai tabel; tombol hapus hanya untuk admin (`can:admin`)
- [ ] Tangani hapus pemilik yang masih punya kucing (tampilkan pesan error, jangan crash)
- ✅ Selesai jika: tambah/ubah/hapus tersimpan di DB dan validasi bekerja.

### Fase 5: CRUD Kucing
- [ ] `KucingController`, view index (tampilkan nama pemilik, pencarian), create, edit
- [ ] Dropdown pemilik dari database; validasi sesuai tabel
- ✅ Selesai jika: relasi ke pemilik tampil benar.

### Fase 6: CRUD Paket Layanan
- [ ] `PaketLayananController`, semua route dibatasi `can:admin`
- [ ] Validasi `unique` yang benar saat update
- ✅ Selesai jika: petugas mendapat 403 saat membuka halaman paket.

### Fase 7: CRUD Penitipan
- [ ] `PenitipanController`; form pilih kucing, paket, tanggal, status
- [ ] Hitung `total_biaya` otomatis saat simpan dan ubah
- [ ] Index menampilkan kucing, pemilik, paket, tanggal, total, status; filter status dan pencarian
- ✅ Selesai jika: total biaya sesuai hitungan manual.

### Fase 7b (OPSIONAL): Foto kucing
Kerjakan hanya setelah Fase 1-7 selesai dan diuji. Lewati jika waktu mepet.
- [ ] Migration baru: kolom `foto` (string, nullable) di tabel `kucing`; tambahkan `foto` ke `$fillable`
- [ ] Form tambah/ubah kucing: `enctype="multipart/form-data"` dan `<input type="file" name="foto">`
- [ ] Validasi: `'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024'`
- [ ] Controller: simpan dengan `$request->file('foto')->store('kucing', 'public')`, simpan **path-nya saja** ke database (jangan simpan gambar di database, jangan konversi WebP)
- [ ] Saat update dan delete: hapus file lama dengan `Storage::disk('public')->delete(...)`
- [ ] Tampilan: `asset('storage/' . $kucing->foto)`, dengan gambar placeholder jika `foto` kosong (seeder tidak punya foto)
- [ ] Jalankan `php artisan storage:link`
- ✅ Selesai jika: foto bisa diunggah, diganti, dan terhapus bersama datanya, dan halaman tetap rapi tanpa foto.

### Fase 8: Dashboard
- [ ] Ganti halaman `home` bawaan laravel/ui: jumlah kucing berstatus `dititipkan`, penitipan `selesai`, total pemilik, daftar penitipan aktif terdekat jadwal keluarnya
- ✅ Selesai jika: angka sesuai data di DB.

### Fase 9: Pengujian manual dan perapian
- [ ] Uji: akses tanpa login, role petugas vs admin, validasi tiap form, CSRF (form tanpa `@csrf` harus gagal 419), hapus data berelasi
- [ ] Rapikan kode, hapus kode tidak terpakai, cek tampilan di layar kecil
- [ ] Opsional: feature test sederhana untuk login dan hak akses

### Fase 10: Dokumentasi dan pengumpulan
- [ ] Jika Fase 7b dikerjakan, pastikan `php artisan storage:link` ada di README
- [ ] Lengkapi `README.md` (nama anggota, kontribusi, langkah menjalankan yang sudah diuji dari clone bersih)
- [ ] Buat ERD, simpan di `docs/erd.png`
- [ ] Ambil screenshot semua halaman untuk report
- [ ] Pastikan repo bisa diakses dosen (public atau undang sebagai collaborator), tidak ada `.env` di riwayat commit
- [ ] Tes clone bersih: `composer install`, `npm install`, `migrate --seed`, `npm run dev`, `php artisan serve`

## 7. Pembagian Tugas (acuan branch)

| Anggota | Branch | Cakupan |
|---|---|---|
| Anggota 1 | `feat/anggota1` | Fase 1, 2 (migration users/pemilik/kucing), 3 (Gate), 4, 5 |
| Anggota 2 | `feat/anggota2` | Fase 2 (migration paket/penitipan, seeder), 3 (layout), 6, 7, 8, 10 |
| Bersama | `main` via pull request | Fase 9, review kode satu sama lain |

Kedua anggota harus punya commit nyata di riwayat Git. Kontribusi tidak boleh dipalsukan.

## 8. Cara Berkomunikasi

Mulai dengan menanyakan: nama anggota yang sedang bekerja, branch aktif, dan fase yang akan dikerjakan. Setelah tiap fase, ringkas hasilnya, jelaskan konsep pentingnya dalam bahasa sederhana, lalu tanyakan apakah lanjut ke fase berikutnya.
