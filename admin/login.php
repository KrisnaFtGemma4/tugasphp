<?php
require_once '../includes/auth.php';

if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = bersih($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = koneksiDb()->prepare(
        'SELECT id, name, email, password, role, is_banned FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        setFlash('gagal', 'Email atau password admin salah.');
    } elseif ((int) $user['is_banned'] === 1) {
        setFlash('gagal', 'Akun admin ini dinonaktifkan.');
    } elseif ($user['role'] !== 'admin') {
        setFlash('gagal', 'Akun ini bukan admin. Silakan login sebagai siswa.');
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_nama'] = $user['name'];
        $_SESSION['user_role'] = 'admin';

        setFlash('sukses', 'Selamat datang di panel admin!');
        header('Location: dashboard.php');
        exit;
    }
}

$title = 'Login Admin';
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

<section class="container">
  <div class="form-layout">
    <div class="form-aside">
      <span class="hero-label" style="align-self:flex-start;"><?= ikon('settings', 15) ?> AREA ADMIN</span>
      <h2>Kelola perpustakaan dengan mudah.</h2>
      <p>Halaman khusus pengelola perpustakaan sekolah untuk mengatur koleksi buku dan memproses peminjaman.</p>
      <div class="poin">
        <div><?= ikon('check', 14) ?> Tambah, edit, dan hapus buku</div>
        <div><?= ikon('check', 14) ?> Setujui atau tolak pengajuan pinjam</div>
        <div><?= ikon('check', 14) ?> Proses pengembalian buku</div>
      </div>
    </div>

    <div class="form-card">
      <h2>Login Admin</h2>
      <p class="sub">Masuk menggunakan akun pengelola perpustakaan.</p>

      <?= tampilkanFlash() ?>

      <form action="login.php" method="post" data-loading>
        <div class="field">
          <label for="email">Email Admin</label>
          <input type="email" id="email" name="email" placeholder="admin@perpustakaan.sch.id" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button class="btn btn-primary" type="submit">Masuk ke Dashboard</button>
      </form>

      <p class="form-link"><a href="../index.php"><?= ikon('arrow-left', 14) ?> Kembali ke website siswa</a></p>
    </div>
  </div>
</section>

</body>
</html>
