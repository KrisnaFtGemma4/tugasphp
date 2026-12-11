<?php

/* Koneksi PDO */


// pengaturan DB
define('DB_HOST', 'localhost');
define('DB_NAME', 'perpustakaan');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function koneksiDb()
{
    static $koneksi = null;

    if ($koneksi === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $koneksi = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // gagal koneksi
            http_response_code(500);
            die('Koneksi database gagal. Pastikan MySQL/XAMPP berjalan dan database
                 <strong>perpustakaan</strong> sudah diimpor dari file
                 <code>database/perpustakaan.sql</code>.');
        }
    }

    return $koneksi;
}
