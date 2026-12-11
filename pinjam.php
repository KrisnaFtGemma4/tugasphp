<?php
require_once 'includes/auth.php';
requireLogin(); // hanya siswa yang sudah login yang boleh meminjam

if (isAdmin()) {
    setFlash('gagal', 'Akun admin tidak bisa mengajukan peminjaman buku.');
    header('Location: admin/dashboard.php');
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$db = koneksiDb();

$stmt = $db->prepare(
    'SELECT b.id, b.title, b.author, b.stock, b.cover, c.name AS kategori
     FROM books b
     JOIN categories c ON b.category_id = c.id
     WHERE b.id = ?
     LIMIT 1'
);
$stmt->execute([$id]);
$buku = $stmt->fetch();

if (!$buku) {
    http_response_code(404);
    $title = 'Buku Tidak Ditemukan';
    include 'includes/header.php';
    ?>
    <section class="section">
      <div class="container">
        <div class="admin-panel" style="text-align:center;">
          <h2>Buku tidak ditemukan</h2>
          <p style="color:var(--abu);margin:10px 0 18px;">Buku yang ingin dipinjam tidak ada di database.</p>
          <a class="btn btn-primary" href="katalog.php">Kembali ke Katalog</a>
        </div>
      </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

// pengajuan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPost = (int) ($_POST['id'] ?? 0);

    if ($idPost !== $id) {
        setFlash('gagal', 'Data buku tidak cocok. Silakan ulangi.');
    } elseif ((int) $buku['stock'] < 1) {
        setFlash('gagal', 'Maaf, stok buku ini sedang habis.');
    } else {
        // cek duplikat
        $cek = $db->prepare(
            "SELECT id FROM borrowings
             WHERE user_id = ? AND book_id = ? AND status IN ('menunggu', 'dipinjam')
             LIMIT 1"
        );
        $cek->execute([$_SESSION['user_id'], $id]);

        if ($cek->fetch()) {
            setFlash('gagal', 'Kamu sudah punya pengajuan/peminjaman aktif untuk buku ini.');
        } else {
            $tanggalPinjam = date('Y-m-d');
            $batasKembali  = date('Y-m-d', strtotime('+7 days'));

            $simpan = $db->prepare(
                "INSERT INTO borrowings (user_id, book_id, borrow_date, due_date, status)
                 VALUES (?, ?, ?, ?, 'menunggu')"
            );
            $simpan->execute([$_SESSION['user_id'], $id, $tanggalPinjam, $batasKembali]);

            setFlash('sukses', 'Pengajuan berhasil dikirim! Tunggu persetujuan dari admin.');
            header('Location: status.php');
            exit;
        }
    }
}

$gambar = !empty($buku['cover']) ? 'assets/img/covers/' . $buku['cover'] : 'assets/img/covers/default.svg';
$title  = 'Ajukan Peminjaman';
include 'includes/header.php';
?>

<section class="section">
  <div class="container">
    <p class="breadcrumb">
      <a href="katalog.php">Katalog Buku</a> /
      <a href="detail.php?id=<?= (int) $buku['id'] ?>"><?= htmlspecialchars($buku['title']) ?></a> /
      Ajukan Peminjaman
    </p>

    <div class="detail-wrap" style="max-width: 900px; margin-inline: auto;">
      <div class="detail-cover">
        <img src="<?= htmlspecialchars($gambar) ?>" alt="Sampul <?= htmlspecialchars($buku['title']) ?>">
      </div>

      <div class="detail-info">
        <span class="book-kat"><?= htmlspecialchars($buku['kategori']) ?></span>
        <h1><?= htmlspecialchars($buku['title']) ?></h1>
        <p class="detail-penulis">oleh <strong><?= htmlspecialchars($buku['author']) ?></strong></p>

        <?= tampilkanFlash() ?>

        <div class="meta-grid">
          <div class="meta-item"><small>Stok Tersedia</small><strong class="stok-ok"><?= (int) $buku['stock'] ?> buku</strong></div>
          <div class="meta-item"><small>Lama Peminjaman</small><strong>7 hari</strong></div>
          <div class="meta-item"><small>Tanggal Pengajuan</small><strong><?= tanggalIndo(date('Y-m-d')) ?></strong></div>
          <div class="meta-item"><small>Batas Kembali</small><strong><?= tanggalIndo(date('Y-m-d', strtotime('+7 days'))) ?></strong></div>
        </div>

        <p class="detail-deskripsi">Dengan mengirim pengajuan ini, status buku akan menjadi <strong>menunggu</strong> hingga admin menyetujui peminjaman kamu.</p>

        <form action="pinjam.php?id=<?= (int) $buku['id'] ?>" method="post" data-loading>
          <input type="hidden" name="id" value="<?= (int) $buku['id'] ?>">
          <div class="detail-actions">
            <button class="btn btn-primary" type="submit"><?= ikon('book', 16) ?> Kirim Pengajuan</button>
            <a class="btn btn-outline" href="detail.php?id=<?= (int) $buku['id'] ?>"><?= ikon('arrow-left', 15) ?> Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
