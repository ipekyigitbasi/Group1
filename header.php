<?php
// header.php [Kişi 3]
// Her sayfanın üst kısmı ve menü. Sayfalarda include "header.php"; ile çağrılır.
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Digital Wardrobe</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="header">
    <span class="logo">Digital Wardrobe</span>
    <a href="wardrobe.php">My Wardrobe</a>
    <a href="item.php">Add Item</a>
    <a href="outfit_builder.php">Outfit Builder</a>
    <a href="outfits.php">Saved Outfits</a>
    <a href="stats.php">Stats</a>
    <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
</div>

<div class="content">
