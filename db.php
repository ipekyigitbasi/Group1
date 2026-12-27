<?php
session_start();
include "config.php"; 

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("CONNECTION ERROR");
}
mysqli_set_charset($conn, "utf8mb4");
?>
