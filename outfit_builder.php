<?php

include "db.php";   

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];   
$error = "";                       


if (isset($_POST['outfit_name'])) {
    $name = mysqli_real_escape_string($conn, $_POST['outfit_name']);
    $top = (int) $_POST['top'];         
    $bottom = (int) $_POST['bottom'];
    $shoes = (int) $_POST['shoes'];
    $accessory = (int) ($_POST['accessory'] ?? 0);
    if ($accessory == 0) {
        $accessory = "NULL";
    }
    $result = mysqli_query($conn, "SELECT id FROM items WHERE user_id=$user_id AND (
        (id=$top AND category='top') OR (id=$bottom AND category='bottom') OR (id=$shoes AND category='shoes'))");

    if (mysqli_num_rows($result) == 3) {   
        mysqli_query($conn, "INSERT INTO outfits (user_id, name, top_id, bottom_id, shoes_id, accessory_id, worn_count)
    VALUES ($user_id, '$name', $top, $bottom, $shoes, $accessory, 0)");
        header("Location: outfits.php");   
        exit;
    } else {
        $error = "Please choose a top, a bottom and shoes.";
    }
}

include "header.php";   
?>

<h1>Outfit Builder</h1>

<p class="error"><?php echo $error; ?></p>

<form method="post">
    <table>
        <?php
        $categories = ["top", "bottom", "shoes","accessory"];

        foreach ($categories as $category) {
            echo "<tr><td>" . strtoupper($category) . "</td><td>";

            $result = mysqli_query($conn, "SELECT * FROM items WHERE user_id=$user_id AND category='$category'");

            if (mysqli_num_rows($result) == 0) {   
                echo "You have no $category. <a href='item.php'>Add one</a>";
            } else {

                $required = ($category == "accessory") ? "" : "required";
                echo "<select name='$category' $required>";
                echo "<option value=''>-- choose --</option>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row["id"] . "'>" . $row["name"] . "</option>";
                }
                echo "</select>";
            }

            echo "</td></tr>";
        }
        ?>
        <tr>
            <td>OUTFIT NAME</td>
            <td><input type="text" name="outfit_name" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Save Outfit"></td>
        </tr>
    </table>
</form>

</div>
</body>
</html>
