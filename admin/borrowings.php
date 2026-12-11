<?php
require_once '../includes/auth.php';
requireAdmin('login.php');

$db = koneksiDb();

// aksi admin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int) ($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';

    // transaksi
    $db->beginTransaction();
    try {
        $stmt = $db->prepare(
            'SELECT br.status, br.book_id, b.stock
             FROM borrowings br
             JOIN books b ON br.book_id = b.id
             WHERE br.id = ?
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if (!$data) {
            setFlash('gagal', 'Data peminjaman tidak ditemukan.');
        } elseif ($aksi === 'setujui' && $data['status'] === 'menunggu' && (int) $data['stock'] > 0) {
            $db->prepare("UPDATE borrowings SET status = 'dipinjam' WHERE id = ?")->execute([$id]);
            $db->prepare('UPDATE books SET stock = stock - 1 WHERE id = ?')->execute([$data['book_id']]);
            setFlash('sukses', 'Pengajuan disetujui. Stok buku berkurang 1.');
        } elseif ($aksi === 'tolak' && $data['status'] === 'menunggu') {
            $db->prepare("UPDATE borrowings SET status = 'ditolak' WHERE id = ?")->execute([$id]);
            setFlash('sukses', 'Pengajuan ditolak.');
        } elseif ($aksi === 'kembalikan' && $data['status'] === 'dipinjam') {
            $db->prepare("UPDATE borrowings SET status = 'dikembalikan', return_date = CURDATE() WHERE id = ?")->execute([$id]);
            $db->prepare('UPDATE books SET stock = stock + 1 WHERE id = ?')->execute([$data['book_id']]);
            setFlash('sukses', 'Buku diterima kembali. Stok buku bertambah 1.');
        } else {
            setFlash('gagal', 'Aksi tidak bisa dilakukan pada status saat ini.');
        }

        $db->commit();
    } catch (PDOException $e) {
        $db->rollBack();
        setFlash('gagal', 'Terjadi kesalahan saat memproses data. Silakan coba lagi.');
    }

    header('Location: borrowings.php');
    exit;
}

// daftar pinjam
$statusFilter = (string) ($_GET['status'] ?? 'semua');
$daftarStatus = ['semua', 'menunggu', 'dipinjam', 'dikembalikan', 'ditolak'];
if (!in_array($statusFilter, $daftarStatus, true)) {
    $statusFilter = 'semua';
}

$sql = 'SELECT br.id, br.borrow_date, br.due_date, br.return_date, br.status,
               u.name AS siswa, u.kelas, b.title AS buku
        FROM borrowings br
        JOIN users u ON br.user_id = u.id
        JOIN books b ON br.book_id = b.id';
if ($statusFilter !== 'semua') {
    $sql .= ' WHERE br.status = ?';
    $stmt = $db->prepare($sql . ' ORDER BY br.id DESC');
    $stmt->execute([$statusFilter]);
    $semua = $stmt->fetchAll();
} else {
    $semua = $db->query($sql . ' ORDER BY br.id DESC')->fetchAll();
}

$title = 'Data Peminjaman';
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
      <a href="dashboard.php"><?= ikon('layout-dashboard', 17) ?> Dashboard</a>
      <a href="books.php"><?= ikon('book', 17) ?> Kelola Buku</a>
      <a href="users.php"><?= ikon('users', 17) ?> Kelola Akun</a>
      <a href="borrowings.php" class="active"><?= ikon('inbox', 17) ?> Peminjaman</a>
    </nav>
    <nav class="keluar">
      <a href="../logout.php"><?= ikon('log-out', 17) ?> Keluar</a>
    </nav>
  </aside>

  <main class="admin-main">
    <?= tampilkanFlash() ?>
    <div class="admin-top">
      <div>
        <h1>Data Peminjaman</h1>
        <p>Proses pengajuan pinjam dan pengembalian buku siswa.</p>
      </div>
      <span class="admin-user"><?= ikon('user', 14) ?> <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
    </div>

    <div class="admin-panel">
      <h2>Daftar Peminjaman (<?= count($semua) ?>)</h2>
      <div class="filter-status">
        <?php foreach ($daftarStatus as $s) : ?>
          <a class="chip <?= $statusFilter === $s ? 'active' : '' ?>" href="borrowings.php?status=<?= $s ?>">
            <?= $s === 'semua' ? 'Semua' : ucfirst($s) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="table-wrap">
        <?php if (empty($semua)) : ?>
          <p style="padding:20px;color:var(--abu);">Belum ada data peminjaman.</p>
        <?php else : ?>
          <table>
            <thead>
              <tr><th>#</th><th>Siswa</th><th>Judul Buku</th><th>Pengajuan</th><th>Batas Kembali</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              <?php foreach ($semua as $r) : ?>
                <tr>
                  <td><?= (int) $r['id'] ?></td>
                  <td><?= htmlspecialchars($r['siswa']) ?><br><small style="color:var(--abu);"><?= htmlspecialchars($r['kelas'] ?: '-') ?></small></td>
                  <td><strong><?= htmlspecialchars($r['buku']) ?></strong></td>
                  <td><?= tanggalIndo($r['borrow_date']) ?></td>
                  <td><?= tanggalIndo($r['due_date']) ?></td>
                  <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= ucfirst($r['status']) ?></span></td>
                  <td>
                    <?php if ($r['status'] === 'menunggu') : ?>
                      <form method="post" class="aksi">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="btn btn-primary btn-sm" name="aksi" value="setujui" data-konfirmasi="Setujui peminjaman ini? Stok buku akan berkurang 1.">Setujui</button>
                        <button class="btn btn-outline btn-sm" name="aksi" value="tolak" data-konfirmasi="Tolak pengajuan ini?">Tolak</button>
                      </form>
                    <?php elseif ($r['status'] === 'dipinjam') : ?>
                      <form method="post">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="btn btn-accent btn-sm" name="aksi" value="kembalikan" data-konfirmasi="Yakin buku sudah dikembalikan? Stok akan bertambah 1.">Proses Kembali</button>
                      </form>
                    <?php else : ?>
                      <span style="color:var(--abu);font-size:.82rem;">Selesai</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
