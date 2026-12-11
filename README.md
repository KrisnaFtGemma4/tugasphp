# 📚 Perpustakaan Sekolah Digital

Website perpustakaan sekolah berbasis **PHP Native** dan **MySQL** yang dikembangkan sebagai proyek ujian praktik SMK.

Aplikasi ini dirancang untuk membantu pengelolaan katalog buku, akun siswa, serta proses peminjaman dan pengembalian buku secara digital.

> **Status:** Proyek pendidikan, bukan aplikasi komersial.

## 🛠️ Teknologi

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP Native (tanpa framework)
- **Database:** MySQL
- **Database Connection:** PDO dengan Prepared Statements

## 📁 Struktur Folder

```text
perpustakaan-digital/
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── books.php
│   ├── users.php
│   └── borrowings.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── img/
│       └── covers/
│
├── config/
│   └── database.php
│
├── database/
│   └── perpustakaan.sql
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── auth.php
│   └── icon.php
│
├── index.php
├── katalog.php
├── detail.php
├── login.php
├── register.php
├── pinjam.php
├── status.php
└── logout.php
```

### Keterangan Direktori

| Direktori / File | Fungsi |
|---|---|
| `admin/` | Halaman dan fitur pengelolaan khusus admin. |
| `assets/css/` | File stylesheet aplikasi. |
| `assets/js/` | Script JavaScript untuk interaksi antarmuka. |
| `assets/img/covers/` | Penyimpanan gambar sampul buku. |
| `config/` | Konfigurasi koneksi database. |
| `database/` | Skema database dan data contoh. |
| `includes/` | Komponen dan helper PHP yang digunakan bersama. |
| `index.php` | Halaman utama aplikasi. |
| `katalog.php` | Katalog buku, pencarian, dan filter kategori. |
| `detail.php` | Informasi detail buku dan ketersediaan stok. |
| `login.php` | Halaman login siswa. |
| `register.php` | Registrasi akun siswa. |
| `pinjam.php` | Proses pengajuan peminjaman buku. |
| `status.php` | Informasi status peminjaman siswa. |
| `logout.php` | Proses logout pengguna. |

## ✨ Fitur Utama

### 👨‍🎓 Siswa
- Registrasi dan login akun.
- Melihat katalog buku.
- Mencari buku berdasarkan kata kunci.
- Memfilter buku berdasarkan kategori.
- Melihat detail dan ketersediaan stok buku.
- Mengajukan peminjaman buku.
- Memantau status peminjaman.

### 🔐 Administrator
- Dashboard pengelolaan perpustakaan.
- Menambah, mengedit, dan menghapus data buku.
- Melihat daftar akun siswa.
- Melakukan pemblokiran dan membuka blokir akun.
- Menghapus akun siswa.
- Memproses peminjaman dan pengembalian buku.

### 👥 Pengelolaan Akun Siswa

Fitur pengelolaan akun tersedia melalui `admin/users.php`.

- Menampilkan nama, email, kelas, status akun, dan tanggal pendaftaran.
- **Ban / Unban:** Mengatur status pemblokiran akun melalui kolom `users.is_banned`.
- **Hapus akun:** Menghapus akun beserta riwayat peminjamannya. Stok buku yang masih dipinjam dikembalikan melalui proses transaksi database.

## 🔒 Keamanan

Beberapa mekanisme keamanan yang diterapkan:

- **PDO Prepared Statements:** Digunakan untuk menjalankan query database dan membantu mencegah SQL Injection.
- **Password Hashing:** Password pengguna disimpan menggunakan `password_hash()`.
- **Password Verification:** Autentikasi password menggunakan `password_verify()`.

## 🚀 Cara Menjalankan

Aplikasi dapat dijalankan secara lokal menggunakan **XAMPP**.

### 1. Persiapan

Pastikan perangkat sudah memiliki:
- XAMPP.
- Browser.
- Source code proyek.

### 2. Salin Folder Proyek

Letakkan folder `perpustakaan-digital` ke direktori:

```text
C:\xampp\htdocs\
```

### 3. Jalankan Server

Buka XAMPP Control Panel, kemudian aktifkan:

- Apache
- MySQL

### 4. Import Database

1. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
2. Buat database dengan nama `perpustakaan`.
3. Pilih database tersebut.
4. Import file `database/perpustakaan.sql`.

### 5. Konfigurasi Database

Periksa konfigurasi koneksi database pada:

```text
config/database.php
```

Sesuaikan host, nama database, username, dan password dengan konfigurasi MySQL lokal.

### 6. Jalankan Aplikasi

Buka browser dan akses:

```text
http://localhost/perpustakaan-digital/
```

Aplikasi siap digunakan.

---

## 📝 Catatan

Proyek ini dikembangkan untuk memenuhi kebutuhan ujian praktik SMK dan menjadi sarana pembelajaran pengembangan aplikasi web menggunakan PHP Native dan MySQL.