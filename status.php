<?php
require_once 'includes/auth.php';
requireLogin(); // hanya untuk yang sudah login

$db  = koneksiDb();
$uid = (int) $_SESSION['user_id'];

// jumlah status
$jumlah = ['menunggu' => 0, 'dipinjam' => 0, 'dikembalikan' => 0, 'ditolak' => 0];
$stmt = $db->prepare('SELECT status, COUNT(*) AS jumlah FROM borrowings WHERE user_id = ? GROUP BY status');
$stmt->execute([$uid]);
foreach ($stmt->fetchAll() as $r) {
    if (isset($jumlah[$r['status']])) {
        $jumlah[$r['status']] = (int) $r['jumlah'];
    }
}

// riwayat siswa
$stmt = $db->prepare(
    'SELECT br.id, br.borrow_date, br.due_date, br.return_date, br.status,
            b.title, b.cover
     FROM borrowings br
     JOIN books b ON br.book_id = b.id
     WHERE br.user_id = ?
     ORDER BY br.id DESC'
);
$stmt->execute([$uid]);
$riwayat = $stmt->fetchAll();

$title  = 'Status Peminjaman';
$active = 'status';
include 'includes/header.php';
?>

<div class="container" style="padding-top: 18px;"><?= tampilkanFlash() ?></div>

<section class="page-heading">
  <div class="container">
    <h1>Status Peminjaman</h1>
    <p>Pantau pengajuan dan riwayat buku yang kamu pinjam di perpustakaan sekolah.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));">
      <div class="stat-card"><span>Menunggu</span><strong><?= $jumlah['menunggu'] ?></strong></div>
      <div class="stat-card"><span>Dipinjam</span><strong><?= $jumlah['dipinjam'] ?></strong></div>
      <div class="stat-card"><span>Dikembalikan</span><strong><?= $jumlah['dikembalikan'] ?></strong></div>
      <div class="stat-card"><span>Ditolak</span><strong><?= $jumlah['ditolak'] ?></strong></div>
    </div>

    <div class="section-head">
      <div>
        <span class="section-label">Riwayat Kamu</span>
        <h2>Daftar peminjaman</h2>
      </div>
      <a class="btn btn-outline btn-sm" href="katalog.php">+ Pinjam buku lain</a>
    </div>

    <?php if (empty($riwayat)) : ?>
      <div class="admin-panel" style="text-align:center;">
        <h2>Belum ada peminjaman</h2>
        <p style="color:var(--abu);margin:10px 0 18px;">Kamu belum mengajukan peminjaman buku. Mulai jelajahi katalog kami!</p>
        <a class="btn btn-primary" href="katalog.php">Lihat Katalog Buku</a>
      </div>
    <?php else : ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Judul Buku</th>
              <th>Tanggal Pengajuan</th>
              <th>Batas Kembali</th>
              <th>Tanggal Kembali</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($riwayat as $r) : ?>
              <tr>
                <td><strong><?= htmlspecialchars($r['title']) ?></strong></td>
                <td><?= tanggalIndo($r['borrow_date']) ?></td>
                <td><?= tanggalIndo($r['due_date']) ?></td>
                <td><?= tanggalIndo($r['return_date']) ?></td>
                <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= ucfirst($r['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
