<?php
require_once 'includes/auth.php';

$db = koneksiDb();
$kategoriList = $db->query('SELECT id, name FROM categories ORDER BY id ASC')->fetchAll();

// filter URL
$q          = trim((string) ($_GET['q'] ?? ''));
$kategoriId = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;
if ($kategoriId < 0) {
    $kategoriId = 0;
}

// filter query
$where  = [];
$params = [];

if ($q !== '') {
    $where[]  = '(b.title LIKE ? OR b.author LIKE ?)';
    $like     = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($kategoriId > 0) {
    $where[]  = 'b.category_id = ?';
    $params[] = $kategoriId;
}

$sql = 'SELECT b.id, b.title, b.author, b.stock, b.cover, c.name AS kategori
        FROM books b
        JOIN categories c ON b.category_id = c.id';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.id ASC';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$bukuList = $stmt->fetchAll();

// nama kategori
$namaKategori = 'Semua';
foreach ($kategoriList as $k) {
    if ((int) $k['id'] === $kategoriId) {
        $namaKategori = $k['name'];
        break;
    }
}

$info = 'Menampilkan ' . count($bukuList) . ' buku';
if ($kategoriId > 0) {
    $info .= ' pada kategori ' . $namaKategori;
}
if ($q !== '') {
    $info .= ' dengan kata kunci "' . $q . '"';
}
$info .= '.';

$title = 'Katalog Buku';
$active = 'katalog';
include 'includes/header.php';
?>

<section class="page-heading">
  <div class="container">
    <h1>Katalog Buku</h1>
    <p>Jelajahi seluruh koleksi perpustakaan sekolah. Cari berdasarkan judul atau saring menurut kategori.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <div class="filter-bar">
      <div class="filter-chips">
        <a class="chip <?= $kategoriId === 0 ? 'active' : '' ?>" href="katalog.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>">Semua Buku</a>
        <?php foreach ($kategoriList as $k) : ?>
          <?php
          $link = 'katalog.php?' . http_build_query(array_filter([
              'kategori' => (int) $k['id'],
              'q'        => $q,
          ]));
            ?>
          <a class="chip <?= $kategoriId === (int) $k['id'] ? 'active' : '' ?>" href="<?= htmlspecialchars($link) ?>">
            <?= htmlspecialchars($k['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form class="search-inline" action="katalog.php" method="get">
        <?php if ($kategoriId > 0) : ?>
          <input type="hidden" name="kategori" value="<?= $kategoriId ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Cari judul buku..." aria-label="Cari buku">
        <button type="submit" aria-label="Cari buku"><?= ikon('search', 16) ?></button>
      </form>
    </div>

    <p class="info-hasil"><?= htmlspecialchars($info) ?></p>

    <?php if (empty($bukuList)) : ?>
      <div class="admin-panel" style="text-align:center;">
        <h2>Buku tidak ditemukan</h2>
        <p style="color:var(--abu);margin-bottom:14px;">Coba kata kunci lain atau pilih kategori berbeda.</p>
        <a class="btn btn-outline" href="katalog.php">Lihat semua buku</a>
      </div>
    <?php else : ?>
      <div class="book-grid">
        <?php foreach ($bukuList as $b) : ?>
          <?php $gambar = !empty($b['cover']) ? 'assets/img/covers/' . $b['cover'] : 'assets/img/covers/default.svg'; ?>
          <article class="book-card">
            <a class="book-cover" href="detail.php?id=<?= (int) $b['id'] ?>">
              <img src="<?= htmlspecialchars($gambar) ?>" alt="Sampul <?= htmlspecialchars($b['title']) ?>">
              <span class="stok-badge <?= (int) $b['stock'] > 0 ? 'stok-tersedia' : 'stok-habis' ?>">Stok <?= (int) $b['stock'] ?></span>
            </a>
            <div class="book-body">
              <span class="book-kat"><?= htmlspecialchars($b['kategori']) ?></span>
              <h3 class="book-title"><a href="detail.php?id=<?= (int) $b['id'] ?>"><?= htmlspecialchars($b['title']) ?></a></h3>
              <p class="book-author"><?= htmlspecialchars($b['author']) ?></p>
              <a class="btn btn-outline" href="detail.php?id=<?= (int) $b['id'] ?>">Lihat Detail</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
