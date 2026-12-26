-- Run once after group1 and the abc test account are set up. Images: uploads/fotolar/
USE group1;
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

COMMIT;
