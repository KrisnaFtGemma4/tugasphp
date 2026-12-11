<?php
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$db = koneksiDb();

$stmt = $db->prepare(
    'SELECT b.*, c.name AS kategori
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
          <p style="color:var(--abu);margin:10px 0 18px;">Data buku dengan ID tersebut tidak ada di perpustakaan.</p>
          <a class="btn btn-primary" href="katalog.php">Kembali ke Katalog</a>
        </div>
      </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

// buku terkait
$relatedStmt = $db->prepare(
    'SELECT id, title, author, stock, cover FROM books
     WHERE category_id = ? AND id <> ?
     ORDER BY id ASC LIMIT 3'
);
$relatedStmt->execute([$buku['category_id'], $buku['id']]);
$related = $relatedStmt->fetchAll();

$gambar   = !empty($buku['cover']) ? 'assets/img/covers/' . $buku['cover'] : 'assets/img/covers/default.svg';
$tersedia = (int) $buku['stock'] > 0;

$title = 'Detail Buku';
include 'includes/header.php';
?>

<div class="container">
  <p class="breadcrumb">
    <a href="index.php">Beranda</a> /
    <a href="katalog.php?kategori=<?= (int) $buku['category_id'] ?>"><?= htmlspecialchars($buku['kategori']) ?></a> /
    <?= htmlspecialchars($buku['title']) ?>
  </p>

  <div class="detail-wrap">
    <div class="detail-cover">
      <img src="<?= htmlspecialchars($gambar) ?>" alt="Sampul <?= htmlspecialchars($buku['title']) ?>">
    </div>

    <div class="detail-info">
      <span class="book-kat"><?= htmlspecialchars($buku['kategori']) ?></span>
      <h1><?= htmlspecialchars($buku['title']) ?></h1>
      <p class="detail-penulis">oleh <strong><?= htmlspecialchars($buku['author']) ?></strong></p>

      <div class="meta-grid">
        <div class="meta-item"><small>Penerbit</small><strong><?= htmlspecialchars($buku['publisher'] ?: '-') ?></strong></div>
        <div class="meta-item"><small>Tahun Terbit</small><strong><?= htmlspecialchars($buku['year'] ?: '-') ?></strong></div>
        <div class="meta-item"><small>ISBN</small><strong><?= htmlspecialchars($buku['isbn'] ?: '-') ?></strong></div>
        <div class="meta-item"><small>Kategori</small><strong><?= htmlspecialchars($buku['kategori']) ?></strong></div>
        <div class="meta-item">
          <small>Stok Tersedia</small>
          <strong class="<?= $tersedia ? 'stok-ok' : 'stok-kosong' ?>"><?= (int) $buku['stock'] ?> buku</strong>
        </div>
        <div class="meta-item">
          <small>Status</small>
          <strong class="<?= $tersedia ? 'stok-ok' : 'stok-kosong' ?>">
            <?= $tersedia ? 'Tersedia dipinjam' : 'Stok habis' ?>
          </strong>
        </div>
      </div>

      <p class="detail-deskripsi"><?= nl2br(htmlspecialchars($buku['description'] ?: 'Deskripsi buku belum tersedia.')) ?></p>

      <div class="detail-actions">
        <?php if ($tersedia) : ?>
          <a class="btn btn-primary" href="pinjam.php?id=<?= (int) $buku['id'] ?>"><?= ikon('book', 16) ?> Ajukan Peminjaman</a>
        <?php else : ?>
          <button class="btn btn-primary" disabled>Stok Habis</button>
        <?php endif; ?>
        <a class="btn btn-outline" href="katalog.php"><?= ikon('arrow-left', 15) ?> Kembali ke Katalog</a>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($related)) : ?>
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="section-label">Koleksi Serupa</span>
          <h2>Buku lain dalam kategori ini</h2>
        </div>
      </div>
      <div class="book-grid">
        <?php foreach ($related as $r) : ?>
          <?php $gambarTerkait = !empty($r['cover']) ? 'assets/img/covers/' . $r['cover'] : 'assets/img/covers/default.svg'; ?>
          <article class="book-card">
            <a class="book-cover" href="detail.php?id=<?= (int) $r['id'] ?>">
              <img src="<?= htmlspecialchars($gambarTerkait) ?>" alt="Sampul <?= htmlspecialchars($r['title']) ?>">
              <span class="stok-badge <?= (int) $r['stock'] > 0 ? 'stok-tersedia' : 'stok-habis' ?>">Stok <?= (int) $r['stock'] ?></span>
            </a>
            <div class="book-body">
              <span class="book-kat"><?= htmlspecialchars($buku['kategori']) ?></span>
              <h3 class="book-title"><a href="detail.php?id=<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['title']) ?></a></h3>
              <p class="book-author"><?= htmlspecialchars($r['author']) ?></p>
              <a class="btn btn-outline" href="detail.php?id=<?= (int) $r['id'] ?>">Lihat Detail</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
