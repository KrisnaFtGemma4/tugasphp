# Perpustakaan Sekolah Digital

Website perpustakaan sekolah berbasis PHP Native + MySQL.
Dibuat untuk project ujian praktik SMK (bukan aplikasi komersial).

## Teknologi
- HTML, CSS, JavaScript
- PHP Native (tanpa framework)
- MySQL

## Struktur Folder

```
perpustakaan-digital/
├── admin/                  # Halaman khusus admin
│   ├── login.php
│   ├── dashboard.php
│   ├── books.php           # Tambah, edit, hapus buku
│   ├── users.php           # Lihat akun siswa, ban/unban, hapus akun
│   └── borrowings.php      # Proses peminjaman & pengembalian
├── assets/
│   ├── css/
│   │   └── style.css       # Seluruh style (identitas visual sendiri)
│   ├── js/
│   │   └── script.js       # Interaksi ringan (filter, konfirmasi, dll.)
│   └── img/
│       └── covers/         # Gambar sampul buku
├── config/
│   └── database.php        # Koneksi MySQL (PDO + prepared statement)
├── database/
│   └── perpustakaan.sql    # Skema + data contoh
├── includes/
│   ├── header.php          # Navbar & header (dipakai bersama)
│   ├── footer.php          # Footer (dipakai bersama)
│   ├── auth.php            # Helper session & pengecekan login
│   └── icon.php            # Ikon SVG lokal bergaya Lucide
├── index.php               # Beranda + hero + katalog
├── katalog.php             # Daftar buku + pencarian + filter kategori
├── detail.php              # Detail buku & stok
├── login.php               # Login siswa
├── register.php            # Registrasi siswa
├── pinjam.php              # Proses pengajuan peminjaman
├── status.php              # Status peminjaman siswa
└── logout.php              # Keluar (siswa & admin)
```

## Kelola Akun Siswa (admin/users.php)
- Melihat daftar akun siswa: nama, email, kelas, status, tanggal daftar.
- **Ban / Buka Ban** → kolom `users.is_banned`; akun yang diblokir ditolak saat login.
- **Hapus akun** → riwayat peminjaman siswa ikut dihapus dan stok buku yang masih dipinjam dikembalikan (proses dalam satu transaksi).

## Tahap Pengerjaan
1. ✅ Rancangan struktur folder
2. ✅ Rancang database & relasi (`database/perpustakaan.sql`)
3. ✅ Buat halaman frontend (HTML + CSS + JS)
4. ✅ Implementasi autentikasi (siswa & admin)
5. ✅ Implementasi katalog & pencarian
6. ✅ Implementasi peminjaman & pengembalian
7. ✅ Hubungkan seluruh fitur ke database
8. ✅ Pengujian & perbaikan

## Hasil Pengujian (6 Des 2026)
- ✅ 16 file PHP lolos `php -l` (0 error)
- ✅ Database berhasil diimport: 6 kategori, 3 user, 10 buku, 3 peminjaman
- ✅ Beranda, katalog, pencarian `?q=`, filter `?kategori=`, dan detail buku berfungsi
- ✅ `detail.php?id=999` menghasilkan 404; `status.php` tanpa login dialihkan ke `login.php`
- ✅ Registrasi siswa + login (password tersimpan sebagai hash bcrypt)
- ✅ Pengajuan pinjam → setujui admin (stok −1) → proses kembali (stok +1, tanggal kembali terisi)
- ✅ Tambah, ubah, hapus buku oleh admin; buku dengan riwayat peminjaman tidak bisa dihapus
- ✅ Tampilan lolos pengecekan browser: tanpa error konsol, tanpa request gagal

> Catatan: folder yang dijalankan XAMPP ada di `C:\xampp\htdocs\perpustakaan-digital`.
> Jika mengubah kode di `D:\perpustakaan-digital`, salin ulang ke folder htdocs.

## Catatan Keamanan
- Semua query database menggunakan **prepared statements** (PDO).
- Password disimpan dengan **password_hash()** dan dicek dengan **password_verify()**.

## Cara Menjalankan (XAMPP)
1. Letakkan folder `perpustakaan-digital` di `C:\xampp\htdocs\`.
2. Jalankan Apache & MySQL di XAMPP Control Panel.
3. Buat database `perpustakaan` lalu import `database/perpustakaan.sql`.
4. Buka di browser: `http://localhost/perpustakaan-digital/`.
