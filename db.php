<?php
session_start(); 
$conn = mysqli_connect("localhost","abc","abc","group1"); 

if(!$conn) { 
    die("CONNECTION ERROR"); 
}
mysqli_set_charset($conn,"utf8mb4"); 
?>
