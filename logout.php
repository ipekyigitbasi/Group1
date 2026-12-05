<?php
// logout.php [Kişi 2]
// Oturumu kapatıp login sayfasına döner.
include "db.php";

session_destroy();

header("Location: index.php");
exit;
?>
