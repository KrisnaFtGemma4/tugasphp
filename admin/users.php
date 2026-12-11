<?php
require_once '../includes/auth.php';
requireAdmin('login.php');

$db = koneksiDb();

// aksi akun
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    if ($aksi === 'ban' || $aksi === 'unban') {
        $stmt = $db->prepare("UPDATE users SET is_banned = ? WHERE id = ? AND role = 'siswa'");
        $stmt->execute([$aksi === 'ban' ? 1 : 0, $id]);
        setFlash('sukses', $aksi === 'ban'
            ? 'Akun siswa dinonaktifkan. Siswa tersebut tidak bisa login.'
            : 'Akun siswa diaktifkan kembali.');
    } elseif ($aksi === 'hapus') {
        // hapus + riwayat
        // kembalikan stok
        $db->beginTransaction();
        try {
            $aktif = $db->prepare("SELECT book_id FROM borrowings WHERE user_id = ? AND status = 'dipinjam'");
            $aktif->execute([$id]);
            foreach ($aktif->fetchAll() as $r) {
                $db->prepare('UPDATE books SET stock = stock + 1 WHERE id = ?')->execute([$r['book_id']]);
            }

            $db->prepare('DELETE FROM borrowings WHERE user_id = ?')->execute([$id]);
            $db->prepare("DELETE FROM users WHERE id = ? AND role = 'siswa'")->execute([$id]);
            $db->commit();
            setFlash('sukses', 'Akun siswa beserta riwayat peminjamannya berhasil dihapus.');
        } catch (PDOException $e) {
            $db->rollBack();
            setFlash('gagal', 'Gagal menghapus akun siswa. Silakan coba lagi.');
        }
    }

    header('Location: users.php');
    exit;
}

// daftar siswa
$siswa = $db->query(
    "SELECT id, name, email, kelas, is_banned, created_at
     FROM users WHERE role = 'siswa' ORDER BY id ASC"
)->fetchAll();

$totalSiswa  = count($siswa);
$totalAktif  = 0;
$totalDiban  = 0;
foreach ($siswa as $s) {
    if ((int) $s['is_banned'] === 1) {
        $totalDiban++;
    } else {
        $totalAktif++;
    }
}

$title = 'Kelola Akun Siswa';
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
      <a href="users.php" class="active"><?= ikon('users', 17) ?> Kelola Akun</a>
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
        <h1>Kelola Akun Siswa</h1>
        <p>Lihat akun siswa, nonaktifkan, aktifkan kembali, atau hapus akun.</p>
      </div>
      <span class="admin-user"><?= ikon('user', 14) ?> <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
    </div>

    <div class="stat-grid">
      <div class="stat-card stat-card--siswa">
        <div class="stat-ikon"><?= ikon('users', 22) ?></div>
        <div><span>Total Siswa</span><strong><?= $totalSiswa ?></strong></div>
      </div>
      <div class="stat-card stat-card--buku">
        <div class="stat-ikon"><?= ikon('check-circle', 22) ?></div>
        <div><span>Akun Aktif</span><strong><?= $totalAktif ?></strong></div>
      </div>
      <div class="stat-card stat-card--menunggu">
        <div class="stat-ikon"><?= ikon('x-circle', 22) ?></div>
        <div><span>Akun Diban</span><strong><?= $totalDiban ?></strong></div>
      </div>
    </div>

    <div class="admin-panel">
      <h2>Daftar Akun Siswa (<?= $totalSiswa ?>)</h2>
      <div class="table-wrap">
        <?php if (empty($siswa)) : ?>
          <p style="padding:20px;color:var(--abu);">Belum ada akun siswa.</p>
        <?php else : ?>
          <table>
            <thead>
              <tr><th>#</th><th>Nama</th><th>Email</th><th>Kelas</th><th>Status</th><th>Terdaftar</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              <?php foreach ($siswa as $s) : ?>
                <?php $diban = (int) $s['is_banned'] === 1; ?>
                <tr>
                  <td><?= (int) $s['id'] ?></td>
                  <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                  <td><?= htmlspecialchars($s['email']) ?></td>
                  <td><?= htmlspecialchars($s['kelas'] ?: '-') ?></td>
                  <td>
                    <span class="badge <?= $diban ? 'badge-diban' : 'badge-aktif' ?>">
                      <?= $diban ? 'Diban' : 'Aktif' ?>
                    </span>
                  </td>
                  <td><?= tanggalIndo($s['created_at']) ?></td>
                  <td>
                    <div class="aksi">
                      <form method="post">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <button class="btn btn-sm <?= $diban ? 'btn-outline' : 'btn-accent' ?>"
                                name="aksi" value="<?= $diban ? 'unban' : 'ban' ?>"
                                data-konfirmasi="<?= $diban ? 'Aktifkan kembali akun ini?' : 'Nonaktifkan akun ini? Siswa tidak bisa login.' ?>">
                          <?= $diban ? 'Buka Ban' : 'Ban' ?>
                        </button>
                      </form>
                      <form method="post">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <button class="btn btn-danger btn-sm" type="submit"
                                data-konfirmasi="Hapus akun <?= htmlspecialchars($s['name'], ENT_QUOTES) ?> beserta riwayat peminjamannya?">
                          Hapus
                        </button>
                      </form>
                    </div>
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
