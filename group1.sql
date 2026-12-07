-- group1.sql [Kişi 1]
-- Veritabanının yedeği. Tabloları elle kurmak yerine phpMyAdmin > Import ile de yüklenebilir.
-- DİKKAT: Tabloları silip baştan kurar.
-- Test kullanıcısı: ipek / 123456

CREATE DATABASE IF NOT EXISTS group1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE group1;

-- Eski sürümden kalan tablolar varsa önce onları sil
DROP TABLE IF EXISTS wear_logs;
DROP TABLE IF EXISTS outfit_items;
DROP TABLE IF EXISTS outfits;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

-- Kullanıcılar
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL              -- hash'lenmiş şifre
) ENGINE=InnoDB;

-- Kıyafetler (her kıyafet bir kullanıcıya ait)
CREATE TABLE items (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT NOT NULL,
    name     VARCHAR(100) NOT NULL,
    category VARCHAR(20)  NOT NULL,             -- top, bottom, shoes, outerwear, accessory
    color    VARCHAR(30)  NOT NULL,
    season   VARCHAR(20)  NOT NULL,             -- all, spring, summer, autumn, winter
    photo    VARCHAR(255) NOT NULL,             -- uploads/ içindeki dosya adı
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Kombinler: üç parça ve kaç kez giyildiği aynı satırda
CREATE TABLE outfits (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    name       VARCHAR(100) NOT NULL,
    top_id     INT NOT NULL,
    bottom_id  INT NOT NULL,
    shoes_id   INT NOT NULL,
    worn_count INT NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (top_id)    REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (bottom_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (shoes_id)  REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Test verisi: 1 kullanıcı, 3 kıyafet, 1 kombin (fotoğraflar boş, sitede "No photo" görünür)
INSERT INTO users (id, username, password) VALUES
(1, 'ipek', '$2y$10$8amz5s.wv/TZGyzSgbIDvOxFZlZ5GgQcSPiNQ5UAG0OET.NGFAfAe');

INSERT INTO items (id, user_id, name, category, color, season, photo) VALUES
(1, 1, 'White t-shirt',  'top',    'White', 'summer', ''),
(2, 1, 'Blue jeans',     'bottom', 'Blue',  'all',    ''),
(3, 1, 'White sneakers', 'shoes',  'White', 'all',    '');

INSERT INTO outfits (id, user_id, name, top_id, bottom_id, shoes_id, worn_count) VALUES
(1, 1, 'Casual look', 1, 2, 3, 1);
