-- perpustakaan

CREATE DATABASE IF NOT EXISTS perpustakaan
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

-- hapus child dulu
DROP TABLE IF EXISTS borrowings;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS categories;

-- categories
CREATE TABLE categories (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- users
CREATE TABLE users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,           -- hash
  role       ENUM('siswa', 'admin') NOT NULL DEFAULT 'siswa',
  is_banned  TINYINT(1) NOT NULL DEFAULT 0,   -- 0 aktif, 1 ban
  kelas      VARCHAR(30) DEFAULT NULL,        -- siswa
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- books
CREATE TABLE books (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  title       VARCHAR(200) NOT NULL,
  author      VARCHAR(100) NOT NULL,
  publisher   VARCHAR(100) DEFAULT NULL,
  year        SMALLINT UNSIGNED DEFAULT NULL,
  isbn        VARCHAR(30) DEFAULT NULL,
  stock       INT UNSIGNED NOT NULL DEFAULT 1, -- tersedia
  cover       VARCHAR(255) DEFAULT NULL,       -- file cover
  description TEXT DEFAULT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_books_category (category_id),
  CONSTRAINT fk_books_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- borrowings
CREATE TABLE borrowings (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  book_id     INT UNSIGNED NOT NULL,
  borrow_date DATE NOT NULL,                   -- pengajuan
  due_date    DATE NOT NULL,                   -- batas
  return_date DATE DEFAULT NULL,               -- kembali
  status      ENUM('menunggu', 'dipinjam', 'dikembalikan', 'ditolak')
              NOT NULL DEFAULT 'menunggu',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_borrowings_user (user_id),
  KEY idx_borrowings_book (book_id),
  CONSTRAINT fk_borrowings_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_borrowings_book FOREIGN KEY (book_id)
    REFERENCES books(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- data awal

INSERT INTO categories (id, name, description) VALUES
  (1, 'Fiksi',      'Novel, cerita, dan karya sastra'),
  (2, 'Pendidikan', 'Buku pelajaran dan referensi sekolah'),
  (3, 'Sains',      'Buku sains dan pengetahuan alam'),
  (4, 'Sejarah',    'Buku sejarah Indonesia dan dunia'),
  (5, 'Teknologi',  'Komputer, pemrograman, dan teknologi'),
  (6, 'Biografi',   'Kisah hidup tokoh dan pahlawan');

-- password hash
-- akun awal: admin123 / siswa123
INSERT INTO users (id, name, email, password, role, kelas) VALUES
  (1, 'Admin Perpustakaan', 'admin@perpustakaan.sch.id',
      '$2y$10$cbI7Mxu/hdatI9IS.p1WnuaRnHI/L9R0j/VE5DJA4nIFT8wmI7ZQW', 'admin', NULL),
  (2, 'Siswa Satu', 'siswa@perpustakaan.sch.id',
      '$2y$10$4fdz1FmJhYChVwr1Y0cUgettD13WD0rjhGmLQGzJkIQ7ci4eY.7wK', 'siswa', 'XII RPL 1'),
  (3, 'Siswa Dua', 'siswa2@perpustakaan.sch.id',
      '$2y$10$4fdz1FmJhYChVwr1Y0cUgettD13WD0rjhGmLQGzJkIQ7ci4eY.7wK', 'siswa', 'XI RPL 2');

INSERT INTO books (id, category_id, title, author, publisher, year, isbn, stock, cover, description) VALUES
  (1,  1, 'Laskar Pelangi',            'Andrea Hirata',            'Bentang Pustaka',   2018, '978-979-29-1200-1', 4, 'laskar-pelangi.svg',        'Kisah anak-anak di pulau Belitong yang penuh semangat belajar.'),
  (2,  1, 'Sang Pemimpi',              'Andrea Hirata',            'Bentang Pustaka',   2019, '978-979-29-1450-0', 3, 'sang-pemimpi.svg',           'Lanjutan Laskar Pelangi tentang persahabatan dan cita-cita.'),
  (3,  1, 'Negeri 5 Menara',           'A. Fuadi',                 'Gramedia Pustaka',  2017, '978-979-22-9631-0', 5, 'negeri-5-menara.svg',        'Perjalanan santri yang menemukan arti mimpi dan usaha.'),
  (4,  1, 'Bumi Manusia',             'Pramoedya A. Toer',        'Hasta Mitra',       2020, '978-979-26-9730-7', 2, 'bumi-manusia.svg',           'Novel sejarah yang mengisahkan perjuangan bangsa Indonesia.'),
  (5,  2, 'Matematika SMA Kelas X',    'Kementerian Pendidikan',   'Erlangga',          2021, '978-979-709-811-0', 6, 'matematika-x.svg',           'Buku teks matematika wajib untuk kelas X SMA/SMK.'),
  (6,  2, 'Bahasa Indonesia Kelas XI','Kementerian Pendidikan',   'Erlangga',          2021, '978-979-709-812-7', 5, 'bahasa-indonesia-xi.svg',   'Buku teks bahasa Indonesia untuk kelas XI SMA/SMK.'),
  (7,  3, 'Sains SMA Kelas X',         'Kementerian Pendidikan',   'Erlangga',          2020, '978-979-709-720-5', 4, 'sains-x.svg',                'Buku sains terpadu untuk kelas X SMA/SMK.'),
  (8,  4, 'Sejarah Indonesia Kelas XI','Kementerian Pendidikan',  'Erlangga',          2020, '978-979-709-730-4', 3, 'sejarah-xi.svg',             'Buku sejarah Indonesia untuk kelas XI SMA/SMK.'),
  (9,  5, 'Dasar-Dasar Pemrograman Web','Andi Wahyudi',            'Informatika',       2022, '978-979-29-8800-2', 3, 'dasar-pemrograman-web.svg', 'Pengenalan HTML, CSS, JavaScript, dan PHP untuk pemula.'),
  (10, 6, 'Biografi Pahlawan Nasional','Tim Redaksi',              'Mutiara Ilmu',      2019, '978-979-22-4400-1', 2, 'biografi-pahlawan.svg',     'Kumpulan kisah hidup pahlawan nasional Indonesia.');

INSERT INTO borrowings (id, user_id, book_id, borrow_date, due_date, return_date, status) VALUES
  (1, 3, 1, '2026-12-01', '2026-12-08', NULL,        'menunggu'),
  (2, 2, 5, '2026-11-20', '2026-11-27', NULL,        'dipinjam'),
  (3, 2, 9, '2026-11-01', '2026-11-08', '2026-11-05', 'dikembalikan');
