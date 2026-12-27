-- group1_sql.sql
-- Veritabanı yedeği: 3 tablo + test kullanıcısı + 33 ürün + 4 kombin. Görseller: uploads/fotolar/
-- phpMyAdmin > Import ile yüklenir. DİKKAT: Tabloları silip baştan kurar.
-- Veritabanı bağlantısı: abc / abc (db.php)
-- Siteye giriş için test kullanıcısı: abc / abc

CREATE DATABASE IF NOT EXISTS group1 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE group1;
SET NAMES utf8mb4;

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

-- Kombinler: üç parça, isteğe bağlı aksesuar ve kaç kez giyildiği aynı satırda
CREATE TABLE outfits (
    id         INT NOT NULL AUTO_INCREMENT,
    user_id    INT NOT NULL,
    name       VARCHAR(100) NOT NULL,
    top_id     INT NOT NULL,
    bottom_id  INT NOT NULL,
    shoes_id   INT NOT NULL,
    accessory_id INT DEFAULT NULL,
    worn_count INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY user_id (user_id),
    KEY top_id (top_id),
    KEY bottom_id (bottom_id),
    KEY shoes_id (shoes_id),
    KEY accessory_id (accessory_id),
    -- Kıyafet silinince onu kullanan kombinler de silinir
    FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (top_id)    REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (bottom_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (shoes_id)  REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (accessory_id) REFERENCES items(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Test kullanıcısı (siteye giriş)
INSERT INTO users (id, username, password) VALUES
(1, 'abc', 'abc');

-- Örnek kıyafetler ve aksesuarlar
START TRANSACTION;

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'White T-Shirt', 'top', 'White', 'summer', 'fotolar/white_tshirt.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/white_tshirt.png' OR (i.name = 'White T-Shirt' AND i.category = 'top'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Grey Sweater', 'top', 'Grey', 'winter', 'fotolar/grey_sweater.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/grey_sweater.png' OR (i.name = 'Grey Sweater' AND i.category = 'top'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Satin Blouse', 'top', 'Beige', 'spring', 'fotolar/blouse.png.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/blouse.png.jpeg' OR (i.name = 'Satin Blouse' AND i.category = 'top'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Grey Cardigan', 'top', 'Grey', 'autumn', 'fotolar/cardigan.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/cardigan.jpeg' OR (i.name = 'Grey Cardigan' AND i.category = 'top'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Wide Leg Jeans', 'bottom', 'Blue', 'all', 'fotolar/jean.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/jean.png' OR (i.name = 'Wide Leg Jeans' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Flare Jeans', 'bottom', 'Navy', 'all', 'fotolar/flare_jean.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/flare_jean.jpeg' OR (i.name = 'Flare Jeans' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Grey Trousers', 'bottom', 'Grey', 'autumn', 'fotolar/grey_trousers.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/grey_trousers.png' OR (i.name = 'Grey Trousers' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Cream Trousers', 'bottom', 'Beige', 'spring', 'fotolar/trousers.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/trousers.jpeg' OR (i.name = 'Cream Trousers' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Brown Pleated Skirt', 'bottom', 'Brown', 'autumn', 'fotolar/brown_skirt.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/brown_skirt.jpeg' OR (i.name = 'Brown Pleated Skirt' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Cream Mini Skirt', 'bottom', 'Beige', 'summer', 'fotolar/cream_colored_skirt.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/cream_colored_skirt.jpeg' OR (i.name = 'Cream Mini Skirt' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Mini Skirt', 'bottom', 'Black', 'all', 'fotolar/skirt.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/skirt.jpeg' OR (i.name = 'Black Mini Skirt' AND i.category = 'bottom'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Long Boots', 'shoes', 'Black', 'winter', 'fotolar/black_boots.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/black_boots.jpeg' OR (i.name = 'Black Long Boots' AND i.category = 'shoes'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Ankle Boots', 'shoes', 'Black', 'autumn', 'fotolar/black_boots.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/black_boots.png' OR (i.name = 'Black Ankle Boots' AND i.category = 'shoes'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Brown Cowboy Boots', 'shoes', 'Brown', 'autumn', 'fotolar/boots.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/boots.jpeg' OR (i.name = 'Brown Cowboy Boots' AND i.category = 'shoes'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Brown Platform Boots', 'shoes', 'Brown', 'winter', 'fotolar/brown_platform_boots.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/brown_platform_boots.png' OR (i.name = 'Brown Platform Boots' AND i.category = 'shoes'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black High Heels', 'shoes', 'Black', 'all', 'fotolar/high_heels.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/high_heels.jpeg' OR (i.name = 'Black High Heels' AND i.category = 'shoes'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Long Coat', 'outerwear', 'Black', 'winter', 'fotolar/black_coat.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/black_coat.png' OR (i.name = 'Black Long Coat' AND i.category = 'outerwear'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Beige Short Coat', 'outerwear', 'Beige', 'winter', 'fotolar/short_coat.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/short_coat.jpeg' OR (i.name = 'Beige Short Coat' AND i.category = 'outerwear'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Grey Poncho', 'outerwear', 'Grey', 'autumn', 'fotolar/pancho.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/pancho.jpeg' OR (i.name = 'Grey Poncho' AND i.category = 'outerwear'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Tote Bag', 'accessory', 'Black', 'all', 'fotolar/big_bag.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/big_bag.jpeg' OR (i.name = 'Black Tote Bag' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Handbag', 'accessory', 'Black', 'all', 'fotolar/black_bag.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/black_bag.png' OR (i.name = 'Black Handbag' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Brown Shoulder Bag', 'accessory', 'Brown', 'all', 'fotolar/hand_bag.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/hand_bag.jpeg' OR (i.name = 'Brown Shoulder Bag' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Burgundy Handbag', 'accessory', 'Red', 'autumn', 'fotolar/red_handbag.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/red_handbag.jpeg' OR (i.name = 'Burgundy Handbag' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Mini Bag', 'accessory', 'Black', 'all', 'fotolar/small_bag.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/small_bag.jpeg' OR (i.name = 'Black Mini Bag' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Belt', 'accessory', 'Black', 'all', 'fotolar/black_belt.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/black_belt.png' OR (i.name = 'Black Belt' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Brown Studded Belt', 'accessory', 'Brown', 'all', 'fotolar/brown_belt.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/brown_belt.png' OR (i.name = 'Brown Studded Belt' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Leopard Belt', 'accessory', 'Brown', 'all', 'fotolar/leopard_belt.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/leopard_belt.png' OR (i.name = 'Leopard Belt' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Silver Belt', 'accessory', 'Grey', 'all', 'fotolar/silver_belt.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/silver_belt.png' OR (i.name = 'Silver Belt' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Black Gloves', 'accessory', 'Black', 'winter', 'fotolar/black_gloves.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/black_gloves.jpeg' OR (i.name = 'Black Gloves' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Burgundy Gloves', 'accessory', 'Red', 'winter', 'fotolar/burgundy_gloves.jpeg'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/burgundy_gloves.jpeg' OR (i.name = 'Burgundy Gloves' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Gold Bracelets', 'accessory', 'Other', 'all', 'fotolar/bracelet.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/bracelet.png' OR (i.name = 'Gold Bracelets' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Gold Earrings', 'accessory', 'Other', 'all', 'fotolar/earrings.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/earrings.png' OR (i.name = 'Gold Earrings' AND i.category = 'accessory'))
);

INSERT INTO items (user_id, name, category, color, season, photo)
SELECT u.id, 'Gold Necklace', 'accessory', 'Other', 'all', 'fotolar/necklace.png'
FROM users u
WHERE u.username = 'abc'
AND NOT EXISTS (
    SELECT 1 FROM items i WHERE i.user_id = u.id
    AND (i.photo = 'fotolar/necklace.png' OR (i.name = 'Gold Necklace' AND i.category = 'accessory'))
);

-- Kayıtlı kombinler
INSERT INTO `outfits` (`id`, `user_id`, `name`, `top_id`, `bottom_id`, `shoes_id`, `accessory_id`, `worn_count`) VALUES
(2, 1, 'ecem', 1, 7, 13, NULL, 3),
(3, 1, 'dilay', 4, 5, 14, NULL, 1),
(4, 1, 'ipek', 3, 8, 16, NULL, 3),
(5, 1, 'abc', 1, 9, 12, 20, 1);

COMMIT;
