# Manajemen Buku

Aplikasi web CRUD sederhana untuk mengelola data buku menggunakan PHP Native, MySQL, Bootstrap 5, HTML, CSS, dan JavaScript.

## Teknologi

- PHP Native
- MySQL / MariaDB
- Bootstrap 5
- HTML
- CSS
- JavaScript
- mysqli prepared statement

## Fitur

- Menampilkan daftar buku dalam tabel responsif.
- Menambahkan data buku baru.
- Mengubah data buku.
- Menghapus data buku dengan konfirmasi modal.
- Pencarian berdasarkan judul atau penulis.
- Validasi semua field wajib diisi.
- Notifikasi sukses dan gagal.

## Struktur Folder

```text
project/
├── index.php
├── tambah.php
├── edit.php
├── hapus.php
├── koneksi.php
├── database.sql
├── README.md
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
│
├── partials/
│   └── form-buku.php
│
└── screenshots/
    └── .gitkeep
```

## Cara Menjalankan Project

1. Salin folder project ke direktori web server, misalnya `htdocs` untuk XAMPP atau `www` untuk Laragon.
2. Jalankan Apache dan MySQL.
3. Import file `database.sql` ke MySQL.
4. Sesuaikan konfigurasi database di `koneksi.php` jika diperlukan.
5. Buka aplikasi melalui browser:

```text
http://localhost/manajemenBuku
```

## Cara Import Database

Melalui phpMyAdmin:

1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu Import.
3. Pilih file `database.sql`.
4. Klik Go / Kirim.

Melalui terminal:

```bash
mysql -u root -p < database.sql
```

## Konfigurasi Database

Edit file `koneksi.php`:

```php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_buku';
```

Gunakan credential database dari server hosting ketika aplikasi dideploy.

## Cara Deploy

### Hosting PHP biasa, misalnya InfinityFree

1. Upload semua file project ke folder `htdocs` atau `public_html`.
2. Buat database MySQL dari panel hosting.
3. Import `database.sql` melalui phpMyAdmin hosting.
4. Ubah konfigurasi `koneksi.php` sesuai host, username, password, dan nama database dari hosting.
5. Akses domain atau subdomain hosting.

### Railway

1. Buat service PHP atau deploy dari repository GitHub.
2. Buat database MySQL/MariaDB, atau gunakan layanan database eksternal.
3. Import `database.sql`.
4. Sesuaikan `koneksi.php` dengan credential database production.
5. Pastikan document root mengarah ke folder project.

## Screenshot

Tambahkan screenshot aplikasi ke folder `screenshots/`.

Placeholder:

```text
screenshots/halaman-daftar.png
screenshots/halaman-tambah.png
screenshots/halaman-edit.png
```

## Catatan

- Aplikasi memakai prepared statement untuk mengurangi risiko SQL Injection.
- Bootstrap dimuat dari CDN, sehingga tampilan membutuhkan koneksi internet saat pertama kali dibuka.
