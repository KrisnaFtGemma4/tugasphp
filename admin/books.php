<?php
require_once '../includes/auth.php';
requireAdmin('login.php');

$db = koneksiDb();
$kategoriList = $db->query('SELECT id, name FROM categories ORDER BY id ASC')->fetchAll();

// data edit
$edit = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = $db->prepare('SELECT * FROM books WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
    if (!$edit) {
        setFlash('gagal', 'Buku yang ingin diedit tidak ditemukan.');
    }
}

// upload cover
function uploadCover($file)
{
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['error' => 'Ukuran sampul maksimal 2 MB.'];
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        return ['error' => 'File sampul harus berupa gambar.'];
    }

    $ekstensi  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $diizinkan = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ekstensi, $diizinkan, true)) {
        return ['error' => 'Format gambar harus JPG, PNG, GIF, atau WebP.'];
    }

    $namaBaru = 'buku-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
    $tujuan   = __DIR__ . '/../assets/img/covers/' . $namaBaru;

    if (move_uploaded_file($file['tmp_name'], $tujuan)) {
        return ['nama' => $namaBaru];
    }
    return ['error' => 'Gagal mengunggah sampul.'];
}

// simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') !== 'hapus') {
    $id        = (int) ($_POST['id'] ?? 0);
    $judul     = bersih($_POST['judul'] ?? '');
    $penulis   = bersih($_POST['penulis'] ?? '');
    $penerbit  = bersih($_POST['penerbit'] ?? '');
    $tahun     = (int) ($_POST['tahun'] ?? 0);
    $isbn      = bersih($_POST['isbn'] ?? '');
    $kategori  = (int) ($_POST['kategori'] ?? 0);
    $stok      = max(0, (int) ($_POST['stok'] ?? 0));
    $deskripsi = bersih($_POST['deskripsi'] ?? '');

    $validKategori = false;
    foreach ($kategoriList as $k) {
        if ((int) $k['id'] === $kategori) {
            $validKategori = true;
            break;
        }
    }

    if ($judul === '' || $penulis === '' || !$validKategori) {
        setFlash('gagal', 'Judul, penulis, dan kategori wajib diisi dengan benar.');
    } else {
        $namaCover = null;
        $galatCover = null;

        if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
            $hasil = uploadCover($_FILES['cover']);
            if (isset($hasil['error'])) {
                $galatCover = $hasil['error'];
            } else {
                $namaCover = $hasil['nama'];
            }
        }

        if ($id > 0) {
            // cover lama
            $stmtLama = $db->prepare('SELECT cover FROM books WHERE id = ? LIMIT 1');
            $stmtLama->execute([$id]);
            $lama = $stmtLama->fetch();
            if ($namaCover === null && $lama) {
                $namaCover = $lama['cover'];
            }

            $sql = 'UPDATE books SET category_id=?, title=?, author=?, publisher=?, year=?,
                       isbn=?, stock=?, cover=?, description=? WHERE id=?';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $kategori, $judul, $penulis, $penerbit ?: null,
                $tahun ?: null, $isbn ?: null, $stok, $namaCover,
                $deskripsi ?: null, $id,
            ]);
            $pesan = 'Data buku berhasil diubah.';
        } else {
            $sql = 'INSERT INTO books
                       (category_id, title, author, publisher, year, isbn, stock, cover, description)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $kategori, $judul, $penulis, $penerbit ?: null,
                $tahun ?: null, $isbn ?: null, $stok, $namaCover,
                $deskripsi ?: null,
            ]);
            $pesan = 'Buku berhasil ditambahkan ke katalog.';
        }

        if ($galatCover !== null) {
            setFlash('gagal', $galatCover . ' Data buku tetap disimpan tanpa sampul baru.');
        } else {
            setFlash('sukses', $pesan);
        }
        header('Location: books.php');
        exit;
    }
}

// hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $id = (int) ($_POST['id'] ?? 0);

    $cek = $db->prepare('SELECT COUNT(*) FROM borrowings WHERE book_id = ?');
    $cek->execute([$id]);
    if ((int) $cek->fetchColumn() > 0) {
        setFlash('gagal', 'Buku tidak bisa dihapus karena masih memiliki riwayat peminjaman.');
    } else {
        $db->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
        setFlash('sukses', 'Buku berhasil dihapus.');
    }
    header('Location: books.php');
    exit;
}

// daftar buku
$bukuList = $db->query(
    'SELECT b.*, c.name AS kategori
     FROM books b
     JOIN categories c ON b.category_id = c.id
     ORDER BY b.id ASC'
)->fetchAll();

$title = 'Kelola Buku';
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
      <a href="books.php" class="active"><?= ikon('book', 17) ?> Kelola Buku</a>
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
        <h1><?= $edit ? 'Ubah Buku' : 'Kelola Buku' ?></h1>
        <p>Tambah, ubah, atau hapus buku dalam koleksi perpustakaan.</p>
      </div>
      <button class="btn btn-primary" id="btn-tambah-buku">
        <?= $edit ? 'Tutup Form' : '+ Tambah Buku' ?>
      </button>
    </div>

    <!-- Form tambah / ubah buku -->
    <div class="admin-panel <?= $edit ? '' : 'hidden' ?>" id="form-tambah-buku">
      <h2><?= $edit ? 'Ubah Data Buku: ' . htmlspecialchars($edit['title']) : 'Form Tambah Buku' ?></h2>
      <form action="books.php" method="post" enctype="multipart/form-data" data-loading>
        <?php if ($edit) : ?>
          <input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
          <div class="field">
            <label for="judul">Judul Buku</label>
            <input type="text" id="judul" name="judul" placeholder="Judul buku" value="<?= htmlspecialchars($edit['title'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" placeholder="Nama penulis" value="<?= htmlspecialchars($edit['author'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="penerbit">Penerbit</label>
            <input type="text" id="penerbit" name="penerbit" placeholder="Nama penerbit" value="<?= htmlspecialchars($edit['publisher'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="tahun">Tahun Terbit</label>
            <input type="number" id="tahun" name="tahun" min="1900" max="2100" placeholder="2026" value="<?= htmlspecialchars($edit['year'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" placeholder="978-xxx-xxx-xxxx-x" value="<?= htmlspecialchars($edit['isbn'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
              <?php foreach ($kategoriList as $k) : ?>
                <option value="<?= (int) $k['id'] ?>" <?= ($edit && (int) $edit['category_id'] === (int) $k['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($k['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars($edit['stock'] ?? '1') ?>" required>
          </div>
          <div class="field">
            <label for="cover">Sampul (opsional, maks. 2 MB)</label>
            <input type="file" id="cover" name="cover" accept="image/*">
          </div>
          <div class="field lebar">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Sinopsis singkat buku"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
          </div>
        </div>

        <div class="detail-actions">
          <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Simpan Buku' ?></button>
          <?php if ($edit) : ?>
            <a class="btn btn-outline" href="books.php">Batal Edit</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="admin-panel">
      <h2>Daftar Buku (<?= count($bukuList) ?>)</h2>
      <div class="table-wrap">
        <?php if (empty($bukuList)) : ?>
          <p style="padding:20px;color:var(--abu);">Belum ada buku. Klik tombol "+ Tambah Buku".</p>
        <?php else : ?>
          <table>
            <thead>
              <tr><th>#</th><th>Sampul</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              <?php foreach ($bukuList as $b) : ?>
                <?php
                $gambar = !empty($b['cover'])
                    ? '../assets/img/covers/' . $b['cover']
                    : '../assets/img/covers/default.svg';
                  ?>
                <tr>
                  <td><?= (int) $b['id'] ?></td>
                  <td><img class="thumb-table" src="<?= htmlspecialchars($gambar) ?>" alt="Sampul <?= htmlspecialchars($b['title']) ?>"></td>
                  <td><strong><?= htmlspecialchars($b['title']) ?></strong></td>
                  <td><?= htmlspecialchars($b['author']) ?></td>
                  <td><?= htmlspecialchars($b['kategori']) ?></td>
                  <td><?= (int) $b['stock'] ?></td>
                  <td>
                    <div class="aksi">
                      <a class="btn btn-outline btn-sm" href="books.php?edit=<?= (int) $b['id'] ?>">Edit</a>
                      <form method="post">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit" data-konfirmasi="Yakin ingin menghapus buku ini?">Hapus</button>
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
