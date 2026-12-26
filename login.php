<?php

session_start();
$error = "";

if (isset($_POST['username'])) {

    $un = $_POST['username'];   
    $pass = $_POST['password']; 
    $conn = mysqli_connect('localhost','abc','abc','group1');

    if (!$conn) {
    echo "veritabani failed kanka git manager.osx ten calistirda gel"; 
    } else{
        $query = "SELECT * FROM users WHERE username='".$un."' AND password='".$pass."'";
        $result = mysqli_query($conn, $query); 

    if (mysqli_num_rows($result) > 0) {  
                 
        $user = mysqli_fetch_assoc($result);      

        $_SESSION['user_id'] = $user['id'];       
        $_SESSION['username'] = $user['username'];        
        setcookie("user", $user['username'], time() + 3600, "/"); 

        header("Location: wardrobe.php"); 
        exit;                             
    } else {
        $error = "Wrong username or password.";
    }
    } 
}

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
