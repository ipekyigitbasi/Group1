<?php
// Oturumu kapatıp login sayfasına döner.

session_destroy();

header("Location: login.php");
exit;
?>
