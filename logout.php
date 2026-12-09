<?php
$error = "";
session_start();

// Oturumu kapatıp login sayfasına döner.
session_destroy();

header("Location: login.php");
exit;
?>
