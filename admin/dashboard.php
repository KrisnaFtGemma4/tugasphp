<?php
require_once '../includes/auth.php';
requireAdmin('login.php');

$db = koneksiDb();

$totalBuku  = (int) $db->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalSiswa = (int) $db->query("SELECT COUNT(*) FROM users WHERE role = 'siswa'")->fetchColumn();
$menunggu   = (int) $db->query("SELECT COUNT(*) FROM borrowings WHERE status = 'menunggu'")->fetchColumn();
$dipinjam   = (int) $db->query("SELECT COUNT(*) FROM borrowings WHERE status = 'dipinjam'")->fetchColumn();

$terbaru = $db->query(
    'SELECT br.borrow_date, br.status, u.name AS siswa, b.title AS buku
     FROM borrowings br
     JOIN users u ON br.user_id = u.id
     JOIN books b ON br.book_id = b.id
     ORDER BY br.id DESC
     LIMIT 3'
)->fetchAll();

$title = 'Dashboard Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?> | Perpustakaan Sekolah</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-body">

  <aside class="sidebar">
    <a href="dashboard.php" class="brand">
      <span class="brand-mark"><img src="../assets/img/logo-smkn3.png" alt="Logo SMKN 3 Palu"></span>
      <span class="brand-text"><strong>Perpustakaan sekolah</strong><small>SMKN 3 Palu</small></span>
    </a>
    <nav>
      <a href="dashboard.php" class="active"><?= ikon('layout-dashboard', 17) ?> Dashboard</a>
      <a href="books.php"><?= ikon('book', 17) ?> Kelola Buku</a>
      <a href="users.php"><?= ikon('users', 17) ?> Kelola Akun</a>
      <a href="borrowings.php"><?= ikon('inbox', 17) ?> Peminjaman</a>
    </nav>
    <nav class="keluar">
      <a href="../logout.php"><?= ikon('log-out', 17) ?> Keluar</a>
    </nav>
  </aside>

  <main class="admin-main">
    <?= tampilkanFlash() ?>
    <div class="admin-top">
      <div>
        <h1>Dashboard</h1>
        <p>Ringkasan kondisi perpustakaan sekolah hari ini.</p>
      </div>
      <span class="admin-user"><?= ikon('user', 14) ?> <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
    </div>

    <div class="stat-grid">
      <div class="stat-card stat-card--buku">
        <div class="stat-ikon"><?= ikon('book', 22) ?></div>
        <div><span>Total Buku</span><strong><?= $totalBuku ?></strong></div>
      </div>
      <div class="stat-card stat-card--siswa">
        <div class="stat-ikon"><?= ikon('users', 22) ?></div>
        <div><span>Total Siswa</span><strong><?= $totalSiswa ?></strong></div>
      </div>
      <div class="stat-card stat-card--menunggu">
        <div class="stat-ikon"><?= ikon('clock', 22) ?></div>
        <div><span>Menunggu Proses</span><strong><?= $menunggu ?></strong></div>
      </div>
      <div class="stat-card stat-card--dipinjam">
        <div class="stat-ikon"><?= ikon('book-open', 22) ?></div>
        <div><span>Sedang Dipinjam</span><strong><?= $dipinjam ?></strong></div>
      </div>
    </div>

    <div class="admin-panel">
      <h2>Peminjaman Terbaru</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Siswa</th><th>Judul Buku</th><th>Tanggal</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if (empty($terbaru)) : ?>
              <tr><td colspan="4" style="text-align:center;color:var(--abu);">Belum ada peminjaman.</td></tr>
            <?php else : ?>
              <?php foreach ($terbaru as $r) : ?>
                <tr>
                  <td><?= htmlspecialchars($r['siswa']) ?></td>
                  <td><?= htmlspecialchars($r['buku']) ?></td>
                  <td><?= tanggalIndo($r['borrow_date']) ?></td>
                  <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= ucfirst($r['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <p style="margin-top:14px;"><a class="btn btn-outline btn-sm" href="borrowings.php">Lihat semua peminjaman <?= ikon('arrow-right', 14) ?></a></p>
    </div>
  </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
