# 📚 Perpustakaan Sekolah Digital

Website perpustakaan sekolah berbasis **PHP Native** dan **MySQL**.

Website ini dikembangkan sebagai proyek ujian praktik SMK, dengan tujuan menyediakan layanan perpustakaan digital yang memudahkan siswa dalam mencari buku serta melakukan pengajuan peminjaman secara online.

> **Status:** Proyek pendidikan, bukan website komersial.

## 🛠️ Teknologi yang Digunakan

- HTML
- CSS
- JavaScript
- PHP Native (tanpa framework)
- MySQL
- PDO (PHP Data Objects)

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

## ✨ Fitur Website

### Siswa
- Registrasi dan login.
- Melihat katalog buku.
- Mencari buku berdasarkan kata kunci.
- Memfilter buku berdasarkan kategori.
- Melihat detail dan ketersediaan stok buku.
- Mengajukan peminjaman buku.
- Memantau status peminjaman.

### Administrator
- Dashboard pengelolaan perpustakaan.
- Menambah, mengedit, dan menghapus data buku.
- Melihat daftar akun siswa.
- Memblokir dan membuka blokir akun siswa.
- Menghapus akun siswa.
- Memproses peminjaman dan pengembalian buku.

### Pengelolaan Akun Siswa

Fitur ini tersedia melalui halaman `admin/users.php`.

- Menampilkan nama, email, kelas, status akun, dan tanggal pendaftaran.
- **Ban / Unban:** Mengatur status pemblokiran akun melalui kolom `users.is_banned`.
- **Hapus akun:** Menghapus akun beserta riwayat peminjaman. Stok buku yang masih dipinjam dikembalikan melalui transaksi database.

## 🔒 Keamanan

Beberapa mekanisme keamanan yang diterapkan:

- **Prepared Statements:** Menggunakan PDO untuk membantu mencegah SQL Injection.
- **Password Hashing:** Password disimpan menggunakan `password_hash()`.
- **Password Verification:** Verifikasi password menggunakan `password_verify()`.

## 🚀 Instalasi dan Penggunaan

Website dapat dijalankan secara lokal menggunakan XAMPP.

### 1. Persiapan

Pastikan sudah tersedia:
- XAMPP.
- Browser.
- Source code website.

### 2. Menempatkan Source Code

Salin folder `perpustakaan-digital` ke direktori:

```text
C:\xampp\htdocs\
```

### 3. Menjalankan Server

Buka XAMPP Control Panel, kemudian aktifkan:
- Apache
- MySQL

### 4. Import Database

1. Buka `http://localhost/phpmyadmin`.
2. Buat database bernama `perpustakaan`.
3. Pilih database tersebut.
4. Import file `database/perpustakaan.sql`.

### 5. Konfigurasi Database

Buka file:

```text
config/database.php
```

Sesuaikan host, nama database, username, dan password MySQL dengan konfigurasi lokal.

### 6. Membuka Website

Akses alamat berikut melalui browser:

```text
http://localhost/perpustakaan-digital/
```

Website siap dijalankan.

---

## 📝 Informasi Proyek

Website ini dibuat untuk memenuhi kebutuhan ujian praktik SMK sekaligus menjadi sarana pembelajaran dalam pengembangan website menggunakan PHP Native dan MySQL.