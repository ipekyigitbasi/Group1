<?php
// db.php [Kişi 1]
// Veritabanına bağlanır. Her sayfanın en başında include edilir.

session_start(); // giriş yapan kullanıcıyı hatırlamak için

$conn = mysqli_connect("localhost", "root", "", "group1");

if (!$conn) {
    die("Veritabanına bağlanılamadı!");
}

mysqli_set_charset($conn, "utf8mb4"); // Türkçe karakterler bozulmasın
?>
