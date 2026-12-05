-- group1.sql [Kişi 1]
-- Veritabanı + tablolar + test verisi. phpMyAdmin > Import ile yükleyin.
-- DİKKAT: Tabloları silip baştan kurar.
-- Test kullanıcıları: ipek / 123456 ve aybige / 123456

CREATE DATABASE IF NOT EXISTS group1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE group1;

-- Önce bağlı (çocuk) tablolar silinir, sonra ana tablolar
DROP TABLE IF EXISTS wear_logs;
DROP TABLE IF EXISTS outfit_items;
DROP TABLE IF EXISTS outfits;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

-- users: kullanıcılar
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,          -- hash'lenmiş şifre
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- items: kıyafetler (her kıyafet bir kullanıcıya ait)
CREATE TABLE items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    name       VARCHAR(100) NOT NULL,
    category   VARCHAR(20)  NOT NULL,          -- top, bottom, shoes, outerwear, accessory
    color      VARCHAR(30)  NOT NULL,
    season     VARCHAR(20)  NOT NULL DEFAULT 'all',  -- all, spring, summer, autumn, winter
    photo      VARCHAR(255) NOT NULL DEFAULT '',     -- uploads/ içindeki dosya adı
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Kullanıcı silinirse kıyafetleri de silinsin
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- outfits: kaydedilen kombinler
CREATE TABLE outfits (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    name       VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- outfit_items: hangi kombinde hangi kıyafetler var (çoka-çok ilişki)
CREATE TABLE outfit_items (
    outfit_id INT NOT NULL,
    item_id   INT NOT NULL,
    PRIMARY KEY (outfit_id, item_id),     -- aynı parça aynı kombine iki kez eklenemez
    FOREIGN KEY (outfit_id) REFERENCES outfits(id) ON DELETE CASCADE,
    FOREIGN KEY (item_id)   REFERENCES items(id)   ON DELETE CASCADE
) ENGINE=InnoDB;

-- wear_logs: giyim kayıtları ("Worn today" her basıldığında bir satır)
CREATE TABLE wear_logs (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    outfit_id INT NOT NULL,
    worn_date DATE NOT NULL,
    FOREIGN KEY (outfit_id) REFERENCES outfits(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- TEST VERİSİ (fotoğraflar boş, sitede "No photo" kutusu görünür)
-- İki kullanıcının da şifresi: 123456
INSERT INTO users (id, username, password) VALUES
(1, 'ipek',   '$2y$10$8amz5s.wv/TZGyzSgbIDvOxFZlZ5GgQcSPiNQ5UAG0OET.NGFAfAe'),
(2, 'aybige', '$2y$10$8amz5s.wv/TZGyzSgbIDvOxFZlZ5GgQcSPiNQ5UAG0OET.NGFAfAe');

INSERT INTO items (id, user_id, name, category, color, season, photo) VALUES
(1,  1, 'White linen shirt',   'top',       'White', 'summer', ''),
(2,  1, 'Black turtleneck',    'top',       'Black', 'winter', ''),
(3,  1, 'Striped t-shirt',     'top',       'Navy',  'all',    ''),
(4,  1, 'Blue jeans',          'bottom',    'Blue',  'all',    ''),
(5,  1, 'Beige trousers',      'bottom',    'Beige', 'spring', ''),
(6,  1, 'Black skirt',         'bottom',    'Black', 'autumn', ''),
(7,  1, 'White sneakers',      'shoes',     'White', 'all',    ''),
(8,  1, 'Brown boots',         'shoes',     'Brown', 'winter', ''),
(9,  1, 'Trench coat',         'outerwear', 'Beige', 'autumn', ''),
(10, 1, 'Red scarf',           'accessory', 'Red',   'winter', ''),
(11, 2, 'Green hoodie',        'top',       'Green', 'autumn', ''),
(12, 2, 'Grey sweatpants',     'bottom',    'Grey',  'all',    ''),
(13, 2, 'Black loafers',       'shoes',     'Black', 'all',    '');

INSERT INTO outfits (id, user_id, name) VALUES
(1, 1, 'Casual Friday'),
(2, 1, 'Winter office look'),
(3, 1, 'Summer picnic'),
(4, 2, 'Lazy Sunday');

INSERT INTO outfit_items (outfit_id, item_id) VALUES
(1, 3), (1, 4), (1, 7),
(2, 2), (2, 6), (2, 8),
(3, 1), (3, 5), (3, 7),
(4, 11), (4, 12), (4, 13);

INSERT INTO wear_logs (outfit_id, worn_date) VALUES
(1, '2026-11-20'),
(1, '2026-11-27'),
(1, '2026-12-01'),
(2, '2026-11-25'),
(3, '2026-09-05'),
(4, '2026-11-29');
