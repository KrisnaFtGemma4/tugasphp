<?php
require_once 'includes/auth.php';

// data beranda
$db = koneksiDb();

$kategoriList = $db->query('SELECT id, name FROM categories ORDER BY id ASC')->fetchAll();

$bukuPilihan = $db->query(
    'SELECT b.id, b.title, b.author, b.stock, b.cover, c.name AS kategori
     FROM books b
     JOIN categories c ON b.category_id = c.id
     ORDER BY b.id ASC
     LIMIT 6'
)->fetchAll();

$totalBuku     = (int) $db->query('SELECT COUNT(*) FROM books')->fetchColumn();
$totalKategori = count($kategoriList);

$title = 'Beranda';
$active = 'beranda';
include 'includes/header.php';
?>

<div class="container" style="padding-top: 18px;"><?= tampilkanFlash() ?></div>

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="container hero-inner">
    <div>
      <span class="hero-label"><?= ikon('library', 15) ?> PERPUSTAKAAN SEKOLAH DIGITAL</span>
      <h1>Temukan buku berikutnya untuk <span>masa depanmu.</span></h1>
      <p class="hero-lead">Koleksi buku pelajaran, novel, dan referensi siap menemani perjalanan belajarmu. Cari, pinjam, dan baca dari mana saja.</p>

      <form class="hero-search" action="katalog.php" method="get">
        <input type="search" name="q" placeholder="Cari judul buku, misal: Laskar Pelangi" aria-label="Cari buku">
        <button type="submit">Cari Buku</button>
      </form>

      <div class="hero-stats">
        <div><span><?= $totalBuku ?>+</span><small>Koleksi buku</small></div>
        <div><span><?= $totalKategori ?></span><small>Kategori</small></div>
        <div><span>100%</span><small>Bisa dipinjam siswa</small></div>
      </div>
    </div>

    <div class="hero-art" aria-hidden="true">
      <div class="buku b1"><b>Ilmu itu cahaya</b><small>PERPUSTAKAAN SEKOLAH - 2026</small></div>
      <div class="buku b2"><b>Satu buku, satu mimpi</b><small>PERPUSTAKAAN SEKOLAH - 2026</small></div>
      <div class="buku b3"><b>Baca hari ini</b><small>PERPUSTAKAAN SEKOLAH - 2026</small></div>
      <div class="stiker"><?= ikon('book', 15) ?> Gratis dipinjam!</div>
    </div>
  </div>
</section>

<!-- ================= KATEGORI ================= -->
<section class="section" id="kategori">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-label">Jelajahi Koleksi</span>
        <h2>Buku berdasarkan kategori</h2>
      </div>
      <p>Pilih kategori favoritmu untuk mencari buku lebih cepat.</p>
    </div>

    <div class="kategori-grid">
      <?php foreach ($kategoriList as $k) : ?>
        <a class="kategori-chip" href="katalog.php?kategori=<?= (int) $k['id'] ?>">
          <span><?= ikon('book-open', 16) ?></span> <?= htmlspecialchars($k['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= BUKU PILIHAN ================= -->
<section class="section" style="padding-top: 8px;">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-label">Rekomendasi</span>
        <h2>Buku pilihan untukmu</h2>
      </div>
      <a class="btn btn-outline btn-sm" href="katalog.php">Lihat semua buku <?= ikon('arrow-right', 14) ?></a>
    </div>

    <div class="book-grid">
      <?php foreach ($bukuPilihan as $b) : ?>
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
  </div>
</section>

<!-- ================= CARA MEMINJAM ================= -->
<section class="section" style="padding-top: 8px;">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-label">Panduan Singkat</span>
        <h2>Cara meminjam buku</h2>
      </div>
    </div>
    <div class="langkah-grid">
      <div class="langkah">
        <div class="nomor">1</div>
        <h3>Daftar &amp; Login</h3>
        <p>Buat akun siswa, lalu masuk menggunakan email dan password sekolahmu.</p>
      </div>
      <div class="langkah">
        <div class="nomor">2</div>
        <h3>Cari &amp; Pilih Buku</h3>
        <p>Gunakan pencarian atau filter kategori, lalu lihat detail dan stok buku.</p>
      </div>
      <div class="langkah">
        <div class="nomor">3</div>
        <h3>Ajukan Peminjaman</h3>
        <p>Kirim pengajuan, lalu pantau statusnya lewat halaman Status Peminjaman.</p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
