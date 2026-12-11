<?php
// header bersama
require_once __DIR__ . '/auth.php';

$title  = $title  ?? 'Perpustakaan Sekolah Digital';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0a3f37">
  <title><?= htmlspecialchars($title) ?> | Perpustakaan Sekolah</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
  <div class="topbar">
    <div class="container topbar-inner">
      <span class="topbar-sapa"><?= ikon('book-open', 15) ?> Selamat datang di perpustakaan sekolah digital</span>
      <div class="topbar-links">
        <a href="status.php">Status Peminjaman</a>
        <?php if (sudahLogin()) : ?>
          <a href="<?= isAdmin() ? 'admin/dashboard.php' : 'status.php' ?>">
            <?= ikon('user', 14) ?> <?= htmlspecialchars($_SESSION['user_nama']) ?>
          </a>
          <a href="logout.php" class="topbar-cta"><?= ikon('log-out', 14) ?> Keluar</a>
        <?php else : ?>
          <a href="login.php"><?= ikon('lock', 14) ?> Login</a>
          <a href="register.php" class="topbar-cta">Daftar Siswa</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="navbar">
    <div class="container navbar-inner">
      <a href="index.php" class="brand">
        <span class="brand-mark"><img src="assets/img/logo-smkn3.png" alt="Logo SMKN 3 Palu"></span>
        <span class="brand-text">
          <strong>Perpustakaan sekolah</strong>
          <small>SMKN 3 Palu</small>
        </span>
      </a>

      <nav class="nav-menu" id="nav-menu">
        <a href="index.php" class="<?= $active === 'beranda' ? 'active' : '' ?>">Beranda</a>
        <a href="katalog.php" class="<?= $active === 'katalog' ? 'active' : '' ?>">Katalog Buku</a>
        <a href="index.php#kategori">Kategori</a>
        <a href="status.php" class="<?= $active === 'status' ? 'active' : '' ?>">Status Peminjaman</a>
      </nav>

      <form class="nav-search" action="katalog.php" method="get">
        <input type="search" name="q" placeholder="Cari judul buku..." aria-label="Cari buku">
        <button type="submit" aria-label="Cari buku"><?= ikon('search', 17) ?></button>
      </form>

      <button class="nav-toggle" id="nav-toggle" type="button"
              aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu">
        <span class="ikon-buka"><?= ikon('menu', 21) ?></span>
        <span class="ikon-tutup hidden"><?= ikon('x', 21) ?></span>
      </button>
    </div>
  </div>
</header>

<main>
