<?php
include "db.php";

//giriş yapılı değilse direkt logine yönlendir
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];



// ---------- kıyafet silme ----------
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    // AND user_id  başkasının kıyafeti silnmez
    mysqli_query($conn, "DELETE FROM items WHERE id=$id AND user_id=$user_id");

    header("Location: wardrobe.php");
    exit;
    }




// ---------- düzenleme  ----------
$id = 0;

// Boş form için varsayılan değerler
$item = ["name" => "", "category" => "top", "color" => "Black", "season" => "all", "photo" => ""];

// Düzenlemeyse kıyafeti veritabanından alır
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM items WHERE id = $id AND user_id = $user_id");
    $item = mysqli_fetch_assoc($result);

    if (!$item) { // kıyafet yoksa veya başkasınınsa
        header("Location: wardrobe.php");
        exit;
    }
}



// ---------- yeni kaydediş ----------
if (isset($_POST['name'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    $season = mysqli_real_escape_string($conn, $_POST['season']);
    $photo = $item['photo']; // fotoğraf değişmezse eskisi kalır

    if ($name == "") {
        $error = "Please write a name.";
    }

    // Yeni fotoğraf seçildiyse yükle
        // Yeni fotoğraf seçildiyse uploads/ klasörüne kaydet
    if ($_FILES['photo']['name'] != "") {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)); // dosya uzantısı

        if (in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {   // sadece resim dosyaları
            $photo = time() . "_" . rand(100, 999) . "." . $ext;   // çakışmasın diye yeni ad
            move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo);
        }
    }

    if ($id == 0) {
            mysqli_query($conn, "INSERT INTO items (user_id, name, category, color, season, photo)
                VALUES ($user_id, '$name', '$category', '$color', '$season', '$photo')");
        } else {
            mysqli_query($conn, "UPDATE items SET name = '$name', category = '$category', color = '$color',
                season = '$season', photo = '$photo' WHERE id = $id AND user_id = $user_id");
        }
        header("Location: wardrobe.php");
        exit;
    }

include "header.php";


?>

<h1><?php if ($id == 0) { echo "Add Item"; } else { echo "Edit Item"; } ?></h1>

<form method="post" enctype="multipart/form-data" class="form">
    <table>
        <tr>
            <td>NAME</td>
            <td><input type="text" name="name" value="<?php echo $item['name']; ?>" required></td>
        </tr>
        <tr>
            <td>CATEGORY</td>
            <td>
                <select name="category" id="category">
                    <option value="top">Top</option>
                    <option value="bottom">Bottom</option>
                    <option value="shoes">Shoes</option>
                    <option value="outerwear">Outerwear</option>
                    <option value="accessory">Accessory</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>COLOR</td>
            <td>
                <select name="color" id="color">
                    <option>Black</option>
                    <option>White</option>
                    <option>Grey</option>
                    <option>Beige</option>
                    <option>Brown</option>
                    <option>Blue</option>
                    <option>Navy</option>
                    <option>Green</option>
                    <option>Red</option>
                    <option>Pink</option>
                    <option>Yellow</option>
                    <option>Other</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>SEASON</td>
            <td>
                <select name="season" id="season">
                    <option value="all">All seasons</option>
                    <option value="spring">Spring</option>
                    <option value="summer">Summer</option>
                    <option value="autumn">Autumn</option>
                    <option value="winter">Winter</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>PHOTO</td>
            <td><input type="file" name="photo" id="photo" accept="image/*"></td>
        </tr>
        <?php
        // Düzenlenen kıyafetin fotoğrafı varsa göster
        if ($item['photo'] != "") {
            echo "<tr><td></td><td><img src='uploads/" . $item['photo'] . "' width='150'></td></tr>";
        }
        ?>
        <tr>
            <td></td>
            <td><input type="submit" value="SAVE"> <a href="wardrobe.php">Cancel</a></td>
        </tr>
    </table>
</form>

<script>
// Düzenlerken kıyafetin eski değerleri listelerde seçili gelsin
$("#category").val("<?php echo $item['category']; ?>");
$("#color").val("<?php echo $item['color']; ?>");
$("#season").val("<?php echo $item['season']; ?>");
</script>

</div>
</body>
</html>
