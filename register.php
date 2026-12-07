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

    // JavaScript de kontrol ediyor ama JS kapalıysa diye PHP'de tekrar kontrol ediyoruz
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
    <script>
        // Derste yazdığımız kontrol: şifreler aynıysa formu gönder, değilse uyar
        function kontrolet() {
            var pa1 = document.getElementById("password").value;
            var pa2 = document.getElementById("password2").value;

            if (pa1.length < 6) {
                document.getElementById("durum").innerText = "Password must be at least 6 characters.";
            } else if (pa1 === pa2) {
                document.regform.submit();   // yolla
            } else {
                // yollama
                document.getElementById("durum").innerText = "Passwords do not match.";
                document.getElementById("password").value = "";
                document.getElementById("password2").value = "";
                document.regform.password.focus();
            }
        }
    </script>
</head>
<body>

<div class="box">
    <h1>Digital Wardrobe</h1>
    <h2>REGISTER</h2>

    <?php
    if ($error != "") {
        echo "<p class='error'>$error</p>";
    }
    ?>
    <p class="error" id="durum"></p>

    <form name="regform" method="post">
        <table>
            <tr>
                <td>USERNAME</td>
                <td><input type="text" name="username" id="username"></td>
            </tr>
            <tr>
                <td>PASSWORD</td>
                <td><input type="password" name="password" id="password"></td>
            </tr>
            <tr>
                <td>PASSWORD (AGAIN)</td>
                <td><input type="password" name="password2" id="password2"></td>
            </tr>
            <tr>
                <td></td>
                <!-- type="button": form direkt gitmesin, önce kontrolet() çalışsın -->
                <td><input type="button" value="REGISTER" onclick="kontrolet()"></td>
            </tr>
        </table>
    </form>

    <p>Already have an account? <a href="index.php">Login</a></p>
</div>

</body>
</html>
