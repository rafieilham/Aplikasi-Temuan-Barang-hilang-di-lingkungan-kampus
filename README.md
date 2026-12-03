# FoundIt! Polibatam — Sistem Informasi Barang Hilang & Temuan Kampus

Aplikasi web sistem informasi pencarian, pelaporan, verifikasi, dan klaim barang hilang maupun barang temuan di lingkungan Politeknik Negeri Batam (Proyek PBL PRO-13).

## Teknologi yang Digunakan

- **Backend:** PHP 8.1+ (Native, PDO Prepared Statements, PHP Native Session)
- **Database:** MySQL 8.0+ (phpMyAdmin / Laragon)
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript (Vanilla ES6)
- **Lingkungan Lokal:** Laragon (Apache + MySQL)

## Fitur Utama

### Portal Mahasiswa / Publik (Tanpa Login)
- **Katalog Publik (`index.php` & `daftar_laporan.php`):** Langsung terbuka tanpa registrasi; mendukung pencarian kata kunci, filter kategori, tipe laporan (hilang/temuan), dan status barang.
- **Detail Barang (`detail_barang.php`):** Menampilkan informasi lengkap dan instruksi klaim di Posko K3 tanpa membocorkan data pribadi pelapor.
- **Pelaporan Barang (`laporkan_barang.php`):** Pengajuan laporan kehilangan atau penemuan barang lengkap dengan unggah foto (masuk ke antrean verifikasi admin sebelum dipublikasikan).
- **Pengajuan Klaim (`klaim_barang.php`):** Mahasiswa dapat mengajukan klaim disertai bukti deskriptif dan foto pendukung.
- **Lacak Status Laporan (`cek_laporan.php`):** Pelapor dapat memantau status verifikasi (ACC/ditolak) dan progres klaim menggunakan Kode Lacak (`FI-XXXX-XXXX`) atau ID laporan + 4 digit terakhir nomor kontak.

### Portal Admin / Petugas K3 (`admin/`)
- **Autentikasi Aman (`admin/login_admin.php`):** Menggunakan `password_verify()` (bcrypt), PHP Session (`FOUNDIT_ADMIN_SID`), dan pembatas percobaan login gagal.
- **Dashboard & Antrean Verifikasi (`admin/dashboard_admin.php`):** Ringkasan statistik, titik lokasi kehilangan, dan peringatan laporan menunggu ACC.
- **Pengelolaan Katalog & Klaim (`admin/kelola_barang.php`, `admin/detail_kelola_status.php`):** ACC/tolak publikasi laporan, CRUD data barang, validasi klaim mahasiswa, dan penguncian otomatis status final (`dikembalikan`/`ditutup`).
- **Manajemen Kategori, Pelapor & Rekap (`admin/kategori.php`, `admin/pelapor.php`, `admin/rekap.php`):** Pengelolaan kategori MySQL, rekap kontak pelapor/pengklaim, serta ekspor laporan ke Excel dan Word.

## Struktur Direktori

```text
├── admin/                  # Halaman panel administrasi (wajib sesi PHP admin)
├── api/                    # Endpoint backend PHP + PDO MySQL
│   ├── admin/              # Endpoint terproteksi sesi admin
│   ├── config.php          # Loader konfigurasi .env
│   ├── db.php              # Koneksi PDO MySQL
│   ├── helpers.php         # Helper autentikasi, validasi, upload, dan sanitasi
│   ├── katalog.php         # API katalog & detail publik
│   ├── laporan.php         # API pengajuan laporan baru
│   ├── klaim.php           # API pengajuan klaim barang
│   └── cek_laporan.php     # API pelacakan status laporan pelapor
├── assets/
│   ├── images/             # Aset gambar barang & placeholder
│   ├── js/                 # Skrip bersama (config.js, notifications.js, xlsx)
│   └── uploads/            # Folder unggahan foto laporan & klaim (terproteksi .htaccess)
├── index.php               # Halaman utama (Katalog Publik)
├── daftar_laporan.php      # Katalog tampilan tabel
├── detail_barang.php       # Detail barang & status klaim
├── laporkan_barang.php     # Formulir laporan barang hilang/temuan
├── klaim_barang.php        # Formulir pengajuan klaim barang
├── cek_laporan.php         # Pelacakan hasil & status ACC laporan
├── tentang.php             # Informasi Posko K3, alur layanan, dan FAQ
├── database_setup.sql      # Skema MySQL & data awal siap impor phpMyAdmin
├── .env.example            # Contoh konfigurasi environment database
└── .htaccess               # Proteksi file sensitif & directory listing Apache
```

## Panduan Menjalankan di Laragon (Lokal)

1. Simpan proyek di folder `C:\laragon\www\PBL`.
2. Jalankan **Apache** dan **MySQL** melalui Laragon (**Start All**).
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial MySQL lokal Anda:
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=foundit_pbl
   DB_USER=root
   DB_PASS=
   POSKO_WA=6281374414869
   ```
4. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database `foundit_pbl`, lalu impor file `database_setup.sql`.
5. Akses aplikasi di browser melalui **`http://localhost/PBL/`**.
