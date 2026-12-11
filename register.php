<?php
require_once 'includes/auth.php';

// redirect login
if (sudahLogin()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = bersih($_POST['nama'] ?? '');
    $email      = bersih($_POST['email'] ?? '');
    $kelas      = bersih($_POST['kelas'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $email === '' || $kelas === '' || $password === '') {
        setFlash('gagal', 'Semua kolom wajib diisi.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('gagal', 'Format email tidak valid.');
    } elseif (strlen($password) < 6) {
        setFlash('gagal', 'Password minimal 6 karakter.');
    } elseif ($password !== $konfirmasi) {
        setFlash('gagal', 'Konfirmasi password belum cocok.');
    } else {
        $db = koneksiDb();

        // cek email
        $cek = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $cek->execute([$email]);
        if ($cek->fetch()) {
            setFlash('gagal', 'Email sudah terdaftar. Silakan login.');
        } else {
            // hash password
            $hash = password_hash($password, PASSWORD_BCRYPT);

            $simpan = $db->prepare(
                'INSERT INTO users (name, email, password, role, kelas) VALUES (?, ?, ?, ?, ?)'
            );
            $simpan->execute([$nama, $email, $hash, 'siswa', $kelas]);

            setFlash('sukses', 'Registrasi berhasil! Silakan login dengan akun baru kamu.');
            header('Location: login.php');
            exit;
        }
    }
}

$title = 'Registrasi Siswa';
include 'includes/header.php';
?>

<section class="container">
  <div class="form-layout">
    <div class="form-aside">
      <span class="hero-label" style="align-self:flex-start;"><?= ikon('file-pen', 15) ?> PENDAFTARAN</span>
      <h2>Gabung jadi pembaca di perpustakaan sekolah.</h2>
      <p>Cukup isi data berikut untuk membuat akun siswa. Akun dipakai untuk meminjam buku di perpustakaan sekolah.</p>
      <div class="poin">
        <div><?= ikon('check', 14) ?> Gratis untuk seluruh siswa</div>
        <div><?= ikon('check', 14) ?> Data disimpan aman dengan password terenkripsi</div>
        <div><?= ikon('check', 14) ?> Langsung bisa mengajukan peminjaman</div>
      </div>
    </div>

    <div class="form-card">
      <h2>Daftar Siswa</h2>
      <p class="sub">Isi data dengan benar sesuai identitas sekolah.</p>

      <?= tampilkanFlash() ?>

      <form action="register.php" method="post" data-loading>
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" placeholder="Nama siswa" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="nama@sekolah.sch.id" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="kelas">Kelas</label>
          <input type="text" id="kelas" name="kelas" placeholder="Contoh: XII RPL 1" value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
        </div>
        <div class="field">
          <label for="konfirmasi">Ulangi Password</label>
          <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Masukkan lagi password" minlength="6" required>
        </div>
        <button class="btn btn-primary" type="submit">Buat Akun</button>
      </form>

      <p class="form-link">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
