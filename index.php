<?php
// index.php [Kişi 2]
// Login sayfası. localhost/group1 açılınca ilk bu sayfa gelir.
include "db.php";

// Zaten giriş yaptıysa direkt gardıroba git
if (isset($_SESSION['user_id'])) {
    header("Location: wardrobe.php");
    exit;
}

$error = "";

// Form gönderildi mi?
if (isset($_POST['username'])) {
    // mysqli_real_escape_string: SQL injection'a karşı yazıyı güvenli yapar
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($result);

    // password_verify: yazılan şifre ile veritabanındaki hash'i karşılaştırır
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: wardrobe.php");
        exit;
    } else {
        $error = "Wrong username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Digital Wardrobe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h1>Digital Wardrobe</h1>
    <h2>Login</h2>

    <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>

    <form method="post">
        <p>Username:<br><input type="text" name="username" required></p>
        <p>Password:<br><input type="password" name="password" required></p>
        <p><button type="submit">Login</button></p>
    </form>

    <p>No account? <a href="register.php">Register</a></p>
</div>

</body>
</html>
