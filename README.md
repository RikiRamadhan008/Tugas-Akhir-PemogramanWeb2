<<<<<<< HEAD
# MyLaundry — Sistem Manajemen Laundry

Identitas Pengembang

- **Nama** : Riki Ramadhan
- **NIM** : 231011400777
- **Proyek** : MyLaundry Web (v1.0 — 2026)

---

Aplikasi web **Laravel MVC** untuk manajemen operasional laundry dengan database **MySQL**, tampilan **HTML5, Vanilla CSS, Vanilla JavaScript, Laravel Blade**, dan export laporan PDF menggunakan **DomPDF**.

---

## Struktur Folder Project

```text
my-laundry-web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── PelangganController.php
│   │   │   ├── LayananController.php
│   │   │   ├── TransaksiController.php
│   │   │   ├── PembayaranController.php
│   │   │   └── LaporanController.php
│   │   └── Middleware/
│   │       └── CekRole.php
│   └── Models/
│       ├── User.php
│       ├── Pelanggan.php
│       ├── Layanan.php
│       ├── Transaksi.php
│       └── Pembayaran.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── docs/
│   └── screenshots/
├── public/
│   ├── css/mylaundry.css
│   ├── ikon/logo.svg
│   └── js/
│       ├── mylaundry.js
│       ├── transaksi.js
│       ├── pembayaran.js
│       └── laporan.js
├── resources/
│   └── views/
│       ├── layout/
│       ├── komponen/
│       ├── errors/
│       ├── login/
│       ├── dashboard/
│       ├── pelanggan/
│       ├── layanan/
│       ├── transaksi/
│       ├── pembayaran/
│       └── laporan/
├── routes/
│   └── web.php
├── tests/
│   └── Feature/
│       └── MyLaundryFeatureTest.php
├── .env.example
└── README.md
```

---

## Cara Setup & Menjalankan

### 1. Persiapan Database MySQL

- Nyalakan **MySQL** melalui **XAMPP Control Panel** (aktifkan juga **Apache** bila ingin membuka phpMyAdmin).
- Buat database baru `db_mylaundry231011400777` di phpMyAdmin atau lewat perintah SQL:

```sql
CREATE DATABASE IF NOT EXISTS db_mylaundry231011400777
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Instalasi & Konfigurasi `.env`

Buka terminal di direktori proyek `my-laundry-web`, lalu jalankan:

```bash
composer install
```

Salin `.env.example` menjadi `.env` (jika belum ada), lalu atur koneksi database:

```env
APP_NAME="MyLaundry Web"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_mylaundry231011400777
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Key, Migrasi & Seeder

```bash
php artisan key:generate
php artisan migrate --seed
```

### 4. Jalankan Aplikasi

```bash
php artisan serve
```

Buka Google Chrome ke `http://127.0.0.1:8000` (jika port `8000` sedang digunakan aplikasi lain, jalankan `php artisan serve --port=8001` lalu buka `http://127.0.0.1:8001`).

---

## Akun Login & Hak Akses

| Username | Password | Role | Hak Akses |
|---|---|---|---|
| `admin` | `admin123` | Admin | Akses penuh: Dashboard, Pelanggan (CRUD + Hapus), Master Layanan (CRUD), Transaksi (CRUD + Hapus), Pembayaran & Struk, Laporan & Export PDF |
| `kasir` | `kasir123` | Kasir | Operasional harian: Dashboard, Pelanggan (Lihat/Tambah/Edit), Daftar Layanan (Read-only), Transaksi (Lihat/Tambah/Edit/Ubah Status/Nota), Pembayaran & Struk |

---

## Fitur Lengkap

### 1. Login & Autentikasi
- Login menggunakan username & password dengan Laravel Bcrypt hashing dan proteksi CSRF.
- Opsi tampilkan/sembunyikan password, validasi input, dan konfirmasi logout.
- Proteksi halaman dengan middleware `auth` dan pembatasan hak akses menggunakan middleware `role:admin`.

### 2. Dashboard
- Ringkasan data aktual dari MySQL: Total Pelanggan, Total Transaksi, Total Pendapatan, Sedang Diproses (`Proses`/`Dicuci`/`Disetrika`), Selesai, dan Sudah Diambil.
- Daftar tarif layanan aktif, tombol Akses Cepat, dan tabel Transaksi Terbaru.

### 3. Data Pelanggan (CRUD)
- ID otomatis (`PLG-001`, `PLG-002`, ...), tambah, edit, detail + riwayat transaksi, hapus (khusus Admin; dicegah jika masih memiliki transaksi).
- Pencarian real-time & server-side, sorting kolom, serta tombol Chat WhatsApp (`wa.me`).

### 4. Master Layanan (CRUD)
- ID otomatis (`LYN-001`, `LYN-002`, ...), manajemen nama layanan, harga/Kg, estimasi pengerjaan (hari), deskripsi, dan status aktif/nonaktif (dikelola Admin; Kasir melihat daftar tarif secara read-only).

### 5. Transaksi Laundry & Status
- ID otomatis (`TRX-YYYYMMDD-001`), pilih pelanggan & layanan (harga default dan perkiraan tanggal selesai otomatis terisi).
- Perhitungan total harga otomatis di browser dan **dihitung ulang di backend Laravel** (`berat × harga_per_kg`).
- 5 status laundry (`Proses`, `Dicuci`, `Disetrika`, `Selesai`, `Sudah Diambil`) dengan pewarnaan baris, ubah status langsung, filter status, pencarian, cetak nota, serta kirim nota/notifikasi via WhatsApp (`wa.me`).

### 6. Pembayaran & Cetak Struk
- ID otomatis (`PAY-YYYYMMDD-001`), memilih transaksi belum bayar dengan auto-fill detail tagihan.
- Perhitungan kembalian real-time, validasi uang tidak boleh kurang dari tagihan, pencegahan bayar ganda menggunakan `DB::transaction`, dan pembaruan status transaksi otomatis ke `Selesai`.
- Riwayat pembayaran dan cetak struk thermal.

### 7. Laporan & Export PDF (Khusus Admin)
- 4 jenis laporan: Laporan Semua Transaksi (filter tanggal & status), Laporan Pendapatan per Bulan (filter bulan & tahun), Laporan Pembayaran (filter tanggal), dan Laporan Data Pelanggan.
- Preview tabel langsung, Cetak Laporan (`@media print`), dan **Export PDF** menggunakan DomPDF.

---

## Teknologi

| Komponen | Versi |
|---|---|
| PHP | 8.5.6 |
| Laravel | 13.45.0 |
| Database | MySQL / MariaDB 10.4 (XAMPP) |
| Frontend | HTML5, Vanilla CSS, Vanilla JS, Laravel Blade |
| Export PDF | barryvdh/laravel-dompdf 3.1.2 |
| Package Manager | Composer 2.9.7 |
| Browser | Google Chrome |

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USER {
        int id PK
        varchar username UK
        varchar password
        varchar nama_lengkap
        enum role
        timestamp created_at
        timestamp updated_at
    }

    PELANGGAN {
        varchar id_pelanggan PK
        varchar nama
        varchar no_hp
        text alamat
        timestamp created_at
        timestamp updated_at
    }

    LAYANAN {
        varchar id_layanan PK
        varchar nama_layanan UK
        decimal harga_per_kg
        tinyint estimasi_hari
        text deskripsi
        boolean aktif
        timestamp created_at
        timestamp updated_at
    }

    TRANSAKSI {
        varchar id_transaksi PK
        varchar id_pelanggan FK
        varchar id_layanan FK
        varchar jenis_laundry
        decimal berat
        decimal harga_per_kg
        decimal total_harga
        date tgl_masuk
        date tgl_selesai
        enum status
        text catatan
        timestamp created_at
        timestamp updated_at
    }

    PEMBAYARAN {
        varchar id_pembayaran PK
        varchar id_transaksi FK "UK"
        decimal total_bayar
        decimal uang_bayar
        decimal kembalian
        timestamp tgl_bayar
        enum status_bayar
        timestamp updated_at
    }

    PELANGGAN ||--o{ TRANSAKSI : "melakukan"
    LAYANAN |o--o{ TRANSAKSI : "digunakan pada"
    TRANSAKSI ||--o| PEMBAYARAN : "memiliki"
```

---

## Database Schema

```text
user        → id, username, password (Bcrypt), nama_lengkap, role
pelanggan   → id_pelanggan (PLG-001), nama, no_hp, alamat
layanan     → id_layanan (LYN-001), nama_layanan, harga_per_kg, estimasi_hari, deskripsi, aktif
transaksi   → id_transaksi (TRX-YYYYMMDD-001), id_pelanggan (FK), id_layanan (FK),
              jenis_laundry, berat, harga_per_kg, total_harga,
              tgl_masuk, tgl_selesai, status, catatan
pembayaran  → id_pembayaran (PAY-YYYYMMDD-001), id_transaksi (FK, UNIQUE),
              total_bayar, uang_bayar, kembalian, tgl_bayar, status_bayar
```

---

## Pengujian

Pengujian otomatis mencakup seluruh modul, validasi perhitungan backend, Export PDF DomPDF, tautan WhatsApp, serta pemisahan hak akses Admin dan Kasir:

```bash
php artisan test
```

Hasil pengujian aktual: **10 tests passed (131 assertions)**.

---

## Screenshot Aplikasi

### Login
![Halaman Login](docs/screenshots/01-login.png)

### Dashboard
![Halaman Dashboard](docs/screenshots/02-dashboard.png)

### Data Pelanggan
![Halaman Data Pelanggan](docs/screenshots/03-pelanggan.png)

### Master Layanan
![Halaman Master Layanan](docs/screenshots/04-layanan.png)

### Transaksi Laundry
![Halaman Transaksi Laundry](docs/screenshots/05-transaksi.png)

### Pembayaran
![Halaman Pembayaran](docs/screenshots/06-pembayaran.png)

### Laporan
![Halaman Laporan](docs/screenshots/07-laporan.png)

---

## Troubleshooting

- **Koneksi database gagal:** Pastikan MySQL di XAMPP sudah berjalan, database `db_mylaundry231011400777` sudah dibuat, dan konfigurasi `.env` sesuai.
- **Error `No application encryption key`:** Jalankan `php artisan key:generate`.
- **Port 8000 sudah dipakai aplikasi lain:** Jalankan `php artisan serve --port=8001` lalu buka `http://127.0.0.1:8001`.

---

## Author

**Riki Ramadhan**  
NIM : 231011400777  
MyLaundry Web — 2026
=======
# Tugas-Akhir-PemogramanWeb2
Sistem Manajemen Laundry (MyLaundry-Web)
>>>>>>> fabf9eb3af78e2686b21fce3e31ac956d01b315f
