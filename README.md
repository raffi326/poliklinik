# Nama    : Ahmad Raffi Muzacky
# Nim     : A11.2023.15326
# Kelas   : Dev-02
# Matkul  : Bengkel Koding

# Sistem Informasi Poliklinik

Aplikasi web Poliklinik berbasis **Laravel 12** untuk Ujian Akhir Semester (UAS) Bengkel Koding Web Developer. Aplikasi punya tiga role, yaitu **Admin**, **Dokter**, dan **Pasien**. Masing-masing role memiliki menu dan hak akses sendiri.

---

## Daftar Isi
1. [Teknologi](#teknologi)
2. [Fitur per Role](#fitur-per-role)
3. [Fitur Capstone UAS](#fitur-capstone-uas)
4. [Struktur Folder](#struktur-folder)
5. [Database dan Relasi](#database-dan-relasi)
6. [Alur Logika](#alur-logika)
7. [Daftar Route](#daftar-route)
8. [Instalasi](#instalasi)
9. [Pengujian](#pengujian)
10. [Dokumentasi](#dokumentasi)

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2, Laravel 12 |
| Database | MySQL (XAMPP) |
| Frontend | Blade, Tailwind CSS 4, DaisyUI 5, Font Awesome, Vite |
| Export Excel | `maatwebsite/excel` (Laravel Excel) |
| Export PDF | `barryvdh/laravel-dompdf` (DOM PDF) |
| Testing | PHPUnit (SQLite in-memory) |

---

## Fitur per Role

### Admin
- Dashboard admin
- CRUD **Poli**
- CRUD **Dokter**, plus **Export Excel & PDF**
- CRUD **Pasien**, plus **Export Excel & PDF**
- CRUD **Obat** dengan kolom **stok** dan **harga**, plus **Export Excel & PDF**
- **Profile & Ganti Password**

### Dokter
- Dashboard dokter
- CRUD **Jadwal Periksa** (hanya jadwal milik sendiri)
- **Periksa Pasien**: mengisi catatan dan resep obat. Stok obat berkurang otomatis.
- **Riwayat Pasien**: daftar pasien yang sudah diperiksa, beserta detailnya
- **Profile & Ganti Password**

### Pasien
- Registrasi akun (No. RM dibuat otomatis)
- Dashboard pasien
- **Pendaftaran Poli**: pilih poli, jadwal dokter, dan isi keluhan. Nomor antrian dibuat otomatis.
- **Riwayat Pendaftaran Poli**, plus detail hasil pemeriksaan
- **Profile & Ganti Password**

---

## Fitur Capstone UAS

### a. Riwayat Pendaftaran Poli (Pasien)
- Menampilkan **semua pendaftaran milik pasien yang sedang login**, diurutkan **dari yang terbaru**.
- Informasi yang tampil: **nama poli, nama dokter, tanggal jadwal, nomor antrian, dan status pemeriksaan** (Sudah Diperiksa / Belum Diperiksa).
- **Tanggal jadwal** dihitung dari hari praktik dokter yang paling dekat sejak tanggal daftar (accessor `tanggal_jadwal` di model `DaftarPoli`).
- Tombol **Detail** hanya muncul jika status sudah diperiksa. Tombol ini membuka halaman baru berisi **catatan dokter, daftar obat, dan total biaya**.
- Pasien tidak bisa membuka detail milik pasien lain (404).

| File | Keterangan |
|---|---|
| `app/Http/Controllers/Pasien/RiwayatPoliController.php` | `index()` & `show()` |
| `resources/views/pasien/riwayat-poli/index.blade.php` | Tabel riwayat |
| `resources/views/pasien/riwayat-poli/show.blade.php` | Detail pemeriksaan |

### b. Export Excel dan PDF (Laravel Excel & DOM PDF)
Tombol **Export Excel** dan **Export PDF** ada di halaman:
1. **Data Dokter**: Manajemen Dokter (Admin)
2. **Data Pasien**: Manajemen Pasien (Admin)
3. **Data Obat**: Manajemen Obat, **termasuk kolom stok dan harga**

| File | Keterangan |
|---|---|
| `app/Exports/DokterExport.php` | Export Excel data dokter |
| `app/Exports/PasienExport.php` | Export Excel data pasien |
| `app/Exports/ObatExport.php` | Export Excel data obat (harga & stok) |
| `resources/views/exports/*.blade.php` | Template PDF (`layout-pdf`, `dokter-pdf`, `pasien-pdf`, `obat-pdf`) |
| `exportExcel()` / `exportPdf()` | Method di `DokterController`, `PasienController`, `ObatController` |

### c. Ganti Password Tiap Role
- Menu **Profile** bisa diakses oleh **admin, dokter, dan pasien**.
- Form berisi tiga kolom: **password lama, password baru, dan konfirmasi password baru**.
- Validasi:
  - password lama wajib diisi dan harus benar (`current_password`)
  - password baru minimal 6 karakter dan harus berbeda dari password lama
  - konfirmasi harus sama dengan password baru
- **Pesan sukses** tampil jika berhasil. **Pesan error** tampil **di bawah kolom terkait** jika validasi gagal.

| File | Keterangan |
|---|---|
| `app/Http/Controllers/ProfileController.php` | `edit()` & `updatePassword()` |
| `resources/views/profile/edit.blade.php` | Halaman profile + form ganti password |

### d. Integrasi Modul Sebelumnya
- **CRUD Obat** sekarang memiliki kolom `stok` (migrasi `add_stok_to_obat_table`).
- **Resep Dokter & Stok Obat**: saat dokter menyimpan pemeriksaan, stok obat dicek dan dikurangi di dalam satu **transaksi database**. Jika ada obat yang stoknya habis, seluruh proses dibatalkan (rollback) dan muncul pesan error. Obat yang habis tidak bisa dipilih.
- **Jadwal Periksa**: dokter hanya bisa mengubah atau menghapus jadwal miliknya sendiri.

---

## Struktur Folder

Hanya file yang dibuat atau diubah untuk aplikasi ini yang ditampilkan.

```
poliklinik/
├── app/
│   ├── Exports/
│   │   ├── DokterExport.php
│   │   ├── ObatExport.php
│   │   └── PasienExport.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── AdminPoliController.php
│   │   │   │   ├── DokterController.php
│   │   │   │   ├── ObatController.php
│   │   │   │   └── PasienController.php
│   │   │   ├── Dokter/
│   │   │   │   ├── JadwalPeriksaController.php
│   │   │   │   ├── PeriksaPasienController.php
│   │   │   │   └── RiwayatPasienController.php
│   │   │   ├── Pasien/
│   │   │   │   ├── PoliController.php
│   │   │   │   └── RiwayatPoliController.php
│   │   │   ├── AuthController.php
│   │   │   ├── Controller.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── DaftarPoli.php
│       ├── DetailPeriksa.php
│       ├── JadwalPeriksa.php
│       ├── Obat.php
│       ├── Periksa.php
│       ├── Poli.php
│       └── User.php
├── bootstrap/
│   └── app.php                      # registrasi alias middleware 'role'
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php
├── image/                           # screenshot dokumentasi
├── public/
│   └── images/logo-bengkot.png
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── dokter/   (index, create, edit)
│       │   ├── obat/     (index, create, edit)
│       │   ├── pasien/   (index, create, edit)
│       │   └── polis/    (index, create, edit)
│       ├── auth/         (login, register)
│       ├── components/
│       │   ├── layouts/  (app, guest)
│       │   └── partials/ (header, sidebar, footer)
│       ├── dokter/
│       │   ├── dashboard.blade.php
│       │   ├── jadwal-periksa/  (index, create, edit)
│       │   ├── periksa-pasien/  (index, create)
│       │   └── riwayat-pasien/  (index, show)
│       ├── exports/      (layout-pdf, dokter-pdf, pasien-pdf, obat-pdf)
│       ├── pasien/
│       │   ├── dashboard.blade.php
│       │   ├── daftar-poli/     (daftar)
│       │   └── riwayat-poli/    (index, show)
│       └── profile/      (edit)
├── routes/
│   └── web.php
└── tests/
    └── Feature/
        └── UasCapstoneTest.php
```

---

## Database dan Relasi

### ERD

```mermaid
erDiagram
    POLI ||--o{ USERS : "punya dokter"
    USERS ||--o{ JADWAL_PERIKSA : "dokter punya jadwal"
    USERS ||--o{ DAFTAR_POLI : "pasien mendaftar"
    JADWAL_PERIKSA ||--o{ DAFTAR_POLI : "dipilih saat daftar"
    DAFTAR_POLI ||--o{ PERIKSA : "hasil pemeriksaan"
    PERIKSA ||--o{ DETAIL_PERIKSA : "resep"
    OBAT ||--o{ DETAIL_PERIKSA : "diresepkan"

    USERS {
        bigint id PK
        string nama
        string alamat
        string no_ktp
        string no_hp
        string no_rm
        enum role "admin | dokter | pasien"
        bigint id_poli FK "khusus dokter"
        string email
        string password
    }
    POLI {
        bigint id PK
        string nama_poli
        text keterangan
    }
    JADWAL_PERIKSA {
        bigint id PK
        bigint id_dokter FK
        enum hari
        time jam_mulai
        time jam_selesai
    }
    DAFTAR_POLI {
        bigint id PK
        bigint id_pasien FK
        bigint id_jadwal FK
        text keluhan
        int no_antrian
        timestamp created_at "tanggal daftar"
    }
    PERIKSA {
        bigint id PK
        bigint id_daftar_poli FK
        datetime tgl_periksa
        text catatan
        int biaya_periksa
    }
    DETAIL_PERIKSA {
        bigint id PK
        bigint id_periksa FK
        bigint id_obat FK
    }
    OBAT {
        bigint id PK
        string nama_obat
        string kemasan
        int harga
        int stok
    }
```

### Fungsi Tabel

| Tabel | Fungsi | Relasi (Model) |
|---|---|---|
| `users` | Menyimpan akun semua role (admin, dokter, pasien) | `belongsTo(Poli)`, `hasMany(JadwalPeriksa)` |
| `poli` | Data poliklinik (Umum, Gigi, dll.) | `hasMany(User)` sebagai dokter |
| `jadwal_periksa` | Jadwal praktik dokter (hari & jam) | `belongsTo(User)` dokter, `hasMany(DaftarPoli)` |
| `daftar_poli` | Pendaftaran pasien ke jadwal dokter + nomor antrian | `belongsTo(User)` pasien, `belongsTo(JadwalPeriksa)`, `hasMany(Periksa)` |
| `periksa` | Hasil pemeriksaan: catatan & total biaya | `belongsTo(DaftarPoli)`, `hasMany(DetailPeriksa)` |
| `detail_periksa` | Daftar obat yang diresepkan pada satu pemeriksaan | `belongsTo(Periksa)`, `belongsTo(Obat)` |
| `obat` | Master obat: kemasan, harga, dan stok | `hasMany(DetailPeriksa)` |

---

## Alur Logika

### 1. Alur Pemeriksaan Pasien
1. **Pasien** mendaftar ke poli dengan memilih poli, lalu jadwal dokter, lalu mengisi keluhan. Data tersimpan di `daftar_poli` dengan `no_antrian` = jumlah pendaftar pada jadwal tersebut + 1.
2. **Dokter** membuka menu *Periksa Pasien*, yang hanya menampilkan pendaftaran pada jadwal miliknya.
3. Dokter memilih obat dan menulis catatan, lalu klik **Simpan**.
4. Sistem menjalankan semua langkah berikut dalam **satu transaksi**:
   - mengecek stok setiap obat (jika ada yang habis, transaksi dibatalkan dan muncul pesan error)
   - membuat data `periksa` dengan `biaya_periksa` = total harga obat + **Rp150.000** (jasa dokter)
   - membuat `detail_periksa` untuk setiap obat
   - mengurangi `stok` setiap obat sebanyak 1

### 2. Perubahan Status Pemeriksaan
- Status ditentukan dari ada atau tidaknya data `periksa` untuk sebuah `daftar_poli`:
  - belum ada `periksa`: **Belum Diperiksa** (dokter melihat tombol *Periksa*)
  - sudah ada `periksa`: **Sudah Diperiksa** (pasien melihat tombol *Detail*)
- Pasien yang sudah diperiksa tidak bisa diperiksa ulang.

### 3. Riwayat Pasien
- **Pasien**: `daftar_poli` dengan `id_pasien` = user login, diurutkan berdasarkan `created_at` terbaru.
- **Dokter**: `periksa` yang jadwalnya milik dokter login, diurutkan berdasarkan `tgl_periksa` terbaru.

### 4. Pengelolaan Resep & Stok Obat
- Admin mengatur stok lewat **Tambah/Edit Obat**.
- Di halaman obat, stok ditandai **Menipis** (≤ 10) dan **Habis** (0).
- Stok berkurang otomatis setiap kali obat diresepkan dokter.

### 5. Pembatasan Akses (Role)
- Middleware `role` (`app/Http/Middleware/RoleMiddleware.php`) mengecek `users.role`. Jika role tidak sesuai, hasilnya **403**.
- Route dibagi menjadi 3 grup: `admin/*`, `dokter/*`, dan `pasien/*`.
- Selain cek role, data juga dibatasi per pemilik: pasien hanya melihat riwayatnya sendiri, dan dokter hanya mengelola jadwal serta pasien di jadwalnya sendiri.

---

## Daftar Route

| Role | Method | URL | Nama Route | Keterangan |
|---|---|---|---|---|
| Umum | GET/POST | `/login` | `login` | Login |
| Umum | GET/POST | `/register` | `register` | Registrasi pasien |
| Umum | POST | `/logout` | `logout` | Logout |
| Admin | GET | `/admin/dashboard` | `admin.dashboard` | Dashboard |
| Admin | RESOURCE | `/admin/polis` | `polis.*` | CRUD Poli |
| Admin | RESOURCE | `/admin/dokter` | `dokter.*` | CRUD Dokter |
| Admin | RESOURCE | `/admin/pasien` | `pasien.*` | CRUD Pasien |
| Admin | RESOURCE | `/admin/obat` | `obat.*` | CRUD Obat |
| Admin | GET | `/admin/dokter/export/excel` · `/pdf` | `dokter.export.excel` · `dokter.export.pdf` | Export dokter |
| Admin | GET | `/admin/pasien/export/excel` · `/pdf` | `pasien.export.excel` · `pasien.export.pdf` | Export pasien |
| Admin | GET | `/admin/obat/export/excel` · `/pdf` | `obat.export.excel` · `obat.export.pdf` | Export obat |
| Dokter | GET | `/dokter/dashboard` | `dokter.dashboard` | Dashboard |
| Dokter | RESOURCE | `/dokter/jadwal-periksa` | `jadwal-periksa.*` | CRUD Jadwal |
| Dokter | GET/POST | `/dokter/periksa-pasien` | `periksa-pasien.*` | Periksa pasien |
| Dokter | GET | `/dokter/riwayat-pasien` | `riwayat-pasien.*` | Riwayat pasien |
| Pasien | GET | `/pasien/dashboard` | `pasien.dashboard` | Dashboard |
| Pasien | GET/POST | `/pasien/daftar` | `pasien.daftar` | Daftar poli |
| Pasien | GET | `/pasien/riwayat` | `pasien.riwayat.index` | Riwayat pendaftaran |
| Pasien | GET | `/pasien/riwayat/{id}` | `pasien.riwayat.show` | Detail pemeriksaan |
| Semua | GET | `/{role}/profile` | `{role}.profile` | Halaman profile |
| Semua | PUT | `/{role}/profile/password` | `{role}.profile.password` | Ganti password |

> `{role}` = `admin`, `dokter`, atau `pasien`.

---

## Instalasi

### Prasyarat
- XAMPP (PHP 8.2+ dengan ekstensi `gd` dan `zip` aktif, plus MySQL)
- Composer
- Node.js & NPM

### Langkah
```bash
# 1. Clone repository
git clone <link-github-project>
cd poliklinik

# 2. Install dependency
composer install
npm install

# 3. Salin file environment & generate key
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=poliklinik_db
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Buat database 'poliklinik_db' di phpMyAdmin, lalu jalankan migrasi + seeder
php artisan migrate --seed

# 5. Jalankan aplikasi (dua terminal)
npm run dev
php artisan serve
```

Buka `http://127.0.0.1:8000/login`.

### Akun Default (Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | admin |
| Dokter | dokter@gmail.com | dokter |
| Pasien | pasien@gmail.com | pasien |

> Setelah login sebagai admin, isi **stok obat** lewat menu *Manajemen Obat → Edit*. Obat dengan stok 0 tidak bisa diresepkan dokter.

---

## Pengujian

Pengujian otomatis ada di `tests/Feature/UasCapstoneTest.php` dan memakai database SQLite in-memory, sehingga data MySQL tidak berubah.

```bash
php artisan test
```

Skenario yang diuji:
- Riwayat pasien hanya menampilkan milik sendiri, urut dari yang terbaru
- Detail riwayat menampilkan catatan, obat, dan total biaya; ditolak untuk pasien lain atau yang belum diperiksa
- Tanggal jadwal dihitung dari hari praktik dokter
- Export Excel & PDF dokter, pasien, dan obat (hanya admin)
- Ganti password untuk semua role, termasuk validasi error per kolom
- Stok obat berkurang saat diresepkan; obat habis ditolak (rollback)
- CRUD obat dengan stok
- Pesan sukses CRUD dan pesan error login tampil
- Dokter tidak bisa mengakses jadwal atau pasien milik dokter lain
- Pasien tidak bisa diperiksa dua kali
- Pasien hanya bisa mendaftar atas nama akunnya sendiri

---

## Dokumentasi
1. Daftar Poli (Pasien): halaman pendaftaran poli yang dapat diakses oleh pasien.
![Daftar Poli (Pasien)](image/imagependaftaranperiksa.png)

2. Periksa Pasien (Dokter): halaman pemeriksaan pasien yang digunakan oleh dokter.
![Periksa Pasien (Dokter)](image/imageperiksapasien.png)

3. Riwayat Pasien (Dokter): halaman riwayat pemeriksaan pasien yang dapat diakses oleh dokter.
![Riwayat Pasien (Dokter)](image/imageriwayatpasien.png)
