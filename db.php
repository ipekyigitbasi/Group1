<?php
session_start(); //Kullanıcının oturumunu başlatır.
$conn = mysqli_connect("localhost","abc","abc","group1"); //Veritabanına bağlanır.

if(!$conn) { //Eğer bağlantı başarısız olursa.
    die("CONNECTION ERROR"); //Hata mesajı verir ve kodu durdurur. 
}
mysqli_set_charset($conn,"utf8mb4"); //Karakterin düzgün görüntülenmesini sağlar.
?>
