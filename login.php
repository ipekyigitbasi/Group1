<?php

session_start();
$error = "";

//Form gönderildiğinde giriş yapan kullanıcıyı veritabanında arıyor
if (isset($_POST['username'])) {

    $un = $_POST['username'];   //post edilen username $un de saklanıyor
    $pass = $_POST['password']; //post edilen password $pass de saklanıyor
    $conn = mysqli_connect('localhost','abc','abc','group1');

    if (!$conn) {
    echo "veritabani failed kanka git manager.osx ten calistirda gel"; 
    } else{
        $query = "SELECT * FROM users WHERE username='".$un."' AND password='".$pass."'"; // users tablosunda bu kullanıcı adı VE bu şifre olan satırı ara
        $result = mysqli_query($conn, $query); // sorguyu çalıştır

    if (mysqli_num_rows($result) > 0) {  
                 
        $user = mysqli_fetch_assoc($result);      // satır bulunduysa bilgileri ve bulunan satırı al

        $_SESSION['user_id'] = $user['id'];       // diğer sayfa dosyaları bunu arıyorlar ve istiyorlar
        $_SESSION['username'] = $user['username'];        // menüdeki "Welcome" yazısı burdaki usernamei alır
        setcookie("user", $user['username'], time() + 3600, "/"); 

        header("Location: wardrobe.php"); // My Wardrobe sayfasına götürür
        exit;                             // sayfanın geri kalanını çalıştırma

    } else {
        $error = "Wrong username or password.";
    }
    } 
}

// Cookie varsa kullanıcı adı kutusu dolu gelsin
$remembered = "";
if (isset($_COOKIE['user'])) {
    $remembered = htmlspecialchars($_COOKIE['user']);
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Digital Wardrobe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h1>Digital Wardrobe</h1>
    <h2>LOGIN</h2>

    <?php
    if ($error != "") {
        echo "<p class='error'>$error</p>";
    }
    ?>

    <form method="post">
        <table>
            <tr>
                <td>USERNAME</td>
                <td>
                    <?php
                    // Cookie varsa kullanıcı adı kutuya hazır gelsin
                    if (isset($_COOKIE["user"])) {
                        echo '<input name="username" type="text" value="' . $_COOKIE["user"] . '" required>';
                    } else {
                        echo '<input name="username" type="text" required>';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td>PASSWORD</td>
                <td><input name="password" type="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="LOGIN"></td>
            </tr>
        </table>
    </form>

    <p>No account? <a href="register.php">Register</a></p>
</div>

</body>
</html>
