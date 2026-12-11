<?php

/* Session & auth */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/icon.php';

// UTF-8
ini_set('default_charset', 'UTF-8');

// status login
function sudahLogin()
{
    return isset($_SESSION['user_id']);
}

// role admin
function isAdmin()
{
    return sudahLogin() && ($_SESSION['user_role'] ?? '') === 'admin';
}

// wajib login
function requireLogin($tujuan = 'login.php')
{
    if (!sudahLogin()) {
        header('Location: ' . $tujuan);
        exit;
    }
}

// wajib admin
function requireAdmin($tujuan = 'login.php')
{
    if (!isAdmin()) {
        header('Location: ' . $tujuan);
        exit;
    }
}

// simpan notifikasi
function setFlash($jenis, $pesan)
{
    $_SESSION['flash'] = ['jenis' => $jenis, 'pesan' => $pesan];
}

// tampil notifikasi
function tampilkanFlash()
{
    if (!isset($_SESSION['flash'])) {
        return '';
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $sukses = ($flash['jenis'] === 'sukses');
    $kelas  = $sukses ? 'pesan-sukses' : 'pesan-gagal';
    $ikon   = ikon($sukses ? 'check-circle' : 'alert-circle', 18);

    return '<div class="pesan ' . $kelas . '" role="alert">'
        . $ikon
        . '<span>' . htmlspecialchars($flash['pesan']) . '</span>'
        . '<button type="button" class="pesan-tutup" aria-label="Tutup notifikasi">'
        . ikon('x', 16) . '</button>'
        . '</div>';
}

// bersih input
function bersih($nilai)
{
    return trim(strip_tags((string) $nilai));
}

// tanggal Indo
function tanggalIndo($nilai)
{
    if (!$nilai || $nilai === '0000-00-00') {
        return '-';
    }
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $waktu = strtotime($nilai);
    return date('j', $waktu) . ' ' . $namaBulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
}
