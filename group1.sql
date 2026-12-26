-- group1.sql [Kişi 1]
-- Veritabanı yedeği: 3 tablo + test kullanıcısı.
-- phpMyAdmin > Import ile yüklenir. DİKKAT: Tabloları silip baştan kurar.
-- Veritabanı bağlantısı: abc / abc (db.php)
-- Siteye giriş için test kullanıcısı: abc / abc

CREATE DATABASE IF NOT EXISTS group1 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE group1;

-- Önce bağlı tablolar silinir (eski sürümden kalan tablolar da)
DROP TABLE IF EXISTS wear_logs;
DROP TABLE IF EXISTS outfit_items;
DROP TABLE IF EXISTS outfits;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

-- Kullanıcılar (şifre ders örneğindeki gibi düz yazı)
CREATE TABLE users (
    id       INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(50)  NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY username (username)          -- aynı kullanıcı adı iki kez olamaz
) ENGINE=InnoDB;

-- Kıyafetler (her kıyafet bir kullanıcıya ait)
CREATE TABLE items (
    id       INT NOT NULL AUTO_INCREMENT,
    user_id  INT NOT NULL,
    name     VARCHAR(100) NOT NULL,
    category VARCHAR(20)  NOT NULL,         -- top, bottom, shoes, outerwear, accessory
    color    VARCHAR(30)  NOT NULL,
    season   VARCHAR(20)  NOT NULL,         -- all, spring, summer, autumn, winter
    photo    VARCHAR(255) NOT NULL,         -- uploads/ içindeki dosya adı
    PRIMARY KEY (id),
    KEY user_id (user_id),                  -- UNIQUE değil: bir kullanıcının çok kıyafeti olabilir
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Kombinler: üç parça ve kaç kez giyildiği aynı satırda
CREATE TABLE outfits (
    id         INT NOT NULL AUTO_INCREMENT,
    user_id    INT NOT NULL,
    name       VARCHAR(100) NOT NULL,
    top_id     INT NOT NULL,
    bottom_id  INT NOT NULL,
    shoes_id   INT NOT NULL,
    worn_count INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY user_id (user_id),
    KEY top_id (top_id),
    KEY bottom_id (bottom_id),
    KEY shoes_id (shoes_id),
    -- Kıyafet silinince onu kullanan kombinler de silinir
    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (top_id)    REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (bottom_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (shoes_id)  REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Test kullanıcısı (siteye giriş)
INSERT INTO users (id, username, password) VALUES
(1, 'abc', 'abc');
