<?php
$error = "";

if (isset($_POST['username'])) { //form gönderilidimi bakıyor

    $conn = mysqli_connect('localhost','abc','abc','group1');
    //forma girilenleri değişkenlere alıp saklıyoruz.
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $password2 = $_POST['password2'];
    

    // register formunda girilen kullanıcı adı zaten alınmış mı ona bakıyor databasede
    $result = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");

    // JavaScript le form girdilerini kontrol ediyoruz
    if (strlen($username) == 0) {
        $error = "Please enter an username.";
    } elseif (strlen($password) < 3) {
        $error = "Password must be at least 3 characters.";
    } elseif ($password != $password2) {
        $error = "Passwords do not match.";
    } elseif (mysqli_num_rows($result) > 0) {
        $error = "This username is taken.";
    } else {
        // Tüm koşulları gectıkten sonra gırılenlerı veritabanına kaydeder.
        $pass = mysqli_real_escape_string($conn, $password);
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$pass')");
    
        header("Location: login.php");   // kayıt bitti, login sayfasına git
        exit;
    }
}
    


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Digital Wardrobe</title>
    <link rel="stylesheet" href="style.css">

    <script>
        // Hocanın derste yazdığı kontrol: şifreler aynıysa formu gönder, değilse uyar
        function kontrolet() {
            var pa1 = document.getElementById("password").value;
            var pa2 = document.getElementById("password2").value;

            if (pa1.length < 6) {                       // şifre kısaysa uyar, gönderme
                document.getElementById("durum").innerText = "Password must be at least 6 characters.";
            } else if (pa1 === pa2) {                   // şifreler aynıysa
                document.regform.submit();              // formu gönder (yolla)
            } else {                                    // şifreler farklıysa (yollama)
                document.getElementById("durum").innerText = "Passwords do not match."; // uyarı yaz
                document.getElementById("password").value = "";    // şifre kutularını temizle
                document.getElementById("password2").value = "";
            }
        }
    </script>
</head>

<body>

<div class="box">
    <h1>Digital Wardrobe</h1>
    <h2>REGISTER</h2>

    <?php
    //eger yukarda bır sorun olursa sorunu burda göster
    if ($error != "") {
        echo "<p class='error'>$error</p>";
    }
    ?>
    <!--javascript uyarıları buraya yazıyo-->
    <p class="error" id="durum"></p> 

    <form name="regform" method="post"> <!--name="regform" ile JavaScript formu bu isimle buluyor-->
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
                <!-- type="button" koyunca form direkt gitmiyo, önce kontrolet() çalışıyo -->
                <td><input type="button" value="REGISTER" onclick="kontrolet()"></td>
            </tr>
        </table>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
