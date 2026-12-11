<?php
require_once 'includes/auth.php';

// redirect login
if (sudahLogin()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = bersih($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = koneksiDb()->prepare(
        'SELECT id, name, email, password, role, kelas, is_banned FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ((int) $user['is_banned'] === 1) {
            setFlash('gagal', 'Akun kamu dinonaktifkan oleh admin. Hubungi perpustakaan sekolah.');
        } elseif ($user['role'] === 'admin') {
            setFlash('gagal', 'Akun ini adalah admin. Silakan login lewat halaman Login Admin.');
        } else {
            // regenerasi session
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int) $user['id'];
            $_SESSION['user_nama'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_kelas'] = $user['kelas'];

            setFlash('sukses', 'Selamat datang, ' . $user['name'] . '!');
            header('Location: index.php');
            exit;
        }
    } else {
        setFlash('gagal', 'Email atau password salah.');
    }
}

$title = 'Login Siswa';
include 'includes/header.php';
?>

<section class="container">
  <div class="form-layout">
    <div class="form-aside">
      <span class="hero-label" style="align-self:flex-start;"><?= ikon('lock', 15) ?> AREA SISWA</span>
      <h2>Selamat datang kembali, pembaca!</h2>
      <p>Masuk untuk mengajukan peminjaman buku dan memantau status peminjamanmu.</p>
      <div class="poin">
        <div><?= ikon('check', 14) ?> Proses peminjaman lebih cepat</div>
        <div><?= ikon('check', 14) ?> Riwayat buku yang dipinjam tersimpan</div>
        <div><?= ikon('check', 14) ?> Status pengajuan bisa dicek kapan saja</div>
      </div>
    </div>

    <div class="form-card">
      <h2>Login Siswa</h2>
      <p class="sub">Gunakan email dan password yang sudah terdaftar.</p>

      <?= tampilkanFlash() ?>

      <form action="login.php" method="post" data-loading>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="nama@sekolah.sch.id" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button class="btn btn-primary" type="submit">Masuk</button>
      </form>

      <p class="form-link">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
      <p class="form-link">Login sebagai admin? <a href="admin/login.php">Klik di sini</a></p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
