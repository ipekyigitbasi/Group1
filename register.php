<?php
// register.php [Kişi 2]
// Yeni kullanıcı kaydı.
include "db.php";

$error = "";

if (isset($_POST['username'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // Bu kullanıcı adı alınmış mı?
    $result = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");

    if (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password != $password2) {
        $error = "Passwords do not match.";
    } elseif (mysqli_num_rows($result) > 0) {
        $error = "This username is taken.";
    } else {
        // Şifreyi düz yazı olarak değil, hash'leyerek kaydediyoruz
        $hash = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$hash')");

        // Kayıt olan kişiyi direkt giriş yapmış say
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['username'] = trim($_POST['username']);
        header("Location: wardrobe.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Digital Wardrobe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h1>Digital Wardrobe</h1>
    <h2>Register</h2>

    <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>

    <form method="post">
        <p>Username:<br><input type="text" name="username" required></p>
        <p>Password (min. 6 characters):<br><input type="password" name="password" required></p>
        <p>Password again:<br><input type="password" name="password2" required></p>
        <p><button type="submit">Register</button></p>
    </form>

    <p>Already have an account? <a href="index.php">Login</a></p>
</div>

</body>
</html>
