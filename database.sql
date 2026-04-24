-- =====================================================
--  DATABASE: sushi_market
--  Untuk proyek Sushi Fresh Market – PHP 8 MVC
--  Kompatibel: MySQL 5.7+ / MariaDB 10.3+
-- =====================================================

CREATE DATABASE IF NOT EXISTS sushi_market
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sushi_market;

-- ─────────────────────────────────────────
--  TABEL: users
--  Menyimpan akun pengguna (admin / pelanggan)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    username   VARCHAR(60)     NOT NULL UNIQUE,
    password   VARCHAR(255)    NOT NULL COMMENT 'bcrypt hash via password_hash()',
    role       ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
    created_at DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun demo: admin / 123
-- Hash dibuat dengan: password_hash('123', PASSWORD_BCRYPT)
INSERT INTO users (username, password, role) VALUES
    ('admin', '$2y$12$v5oE5F1r5l9xCmT9PY1HhO/UMvFRZB6PrjlWr1bQ2Zt9RRqHf5a6i', 'admin'),
    ('pelanggan1', '$2y$12$v5oE5F1r5l9xCmT9PY1HhO/UMvFRZB6PrjlWr1bQ2Zt9RRqHf5a6i', 'pelanggan');

-- ─────────────────────────────────────────
--  TABEL: produk
--  Katalog menu sushi
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS produk (
    id         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    nama       VARCHAR(120)    NOT NULL,
    harga      INT UNSIGNED    NOT NULL COMMENT 'Harga dalam Rupiah',
    img        VARCHAR(255)    NOT NULL DEFAULT 'img/default.jpg',
    stok       INT UNSIGNED    NOT NULL DEFAULT 0,
    aktif      TINYINT(1)      NOT NULL DEFAULT 1,
    created_at DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO produk (nama, harga, img, stok) VALUES
    ('Salmon Volcano Roll', 30000, 'img/salmon.jpg', 50),
    ('Sushi Tuna Mayo',     25000, 'img/tuna.jpg',   50),
    ('Unagi',               22000, 'img/unagi.jpg',  30);

-- ─────────────────────────────────────────
--  TABEL: pesanan
--  Header transaksi pembelian
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS pesanan (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id      INT UNSIGNED  NULL COMMENT 'NULL = guest checkout',
    nama_pembeli VARCHAR(120)  NOT NULL,
    alamat       TEXT          NOT NULL,
    total        INT UNSIGNED  NOT NULL DEFAULT 0,
    status       ENUM('pending','dibayar','dikirim','selesai','batal')
                               NOT NULL DEFAULT 'pending',
    created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_pesanan_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
--  TABEL: detail_pesanan
--  Item per transaksi (relasi pesanan ↔ produk)
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pesanan_id INT UNSIGNED NOT NULL,
    produk_id  INT UNSIGNED NULL COMMENT 'NULL jika produk sudah dihapus',
    nama       VARCHAR(120) NOT NULL COMMENT 'Snapshot nama saat beli',
    harga      INT UNSIGNED NOT NULL COMMENT 'Snapshot harga saat beli',
    qty        SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    subtotal   INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (pesanan_id) REFERENCES pesanan(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk
        FOREIGN KEY (produk_id) REFERENCES produk(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
--  VIEW: ringkasan_pesanan
--  Memudahkan laporan penjualan
-- ─────────────────────────────────────────
CREATE OR REPLACE VIEW ringkasan_pesanan AS
SELECT
    p.id           AS pesanan_id,
    p.nama_pembeli,
    p.total,
    p.status,
    p.created_at,
    COUNT(d.id)    AS jumlah_item
FROM pesanan p
LEFT JOIN detail_pesanan d ON d.pesanan_id = p.id
GROUP BY p.id;
