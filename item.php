<?php
// item.php [Kişi 2]
// Add Item, Edit Item ve Delete işlemleri bu tek sayfada.
//   item.php        -> yeni kıyafet ekler
//   item.php?id=5   -> 5 numaralı kıyafeti düzenler
//   POST delete_id  -> kıyafeti siler (My Wardrobe'daki Delete butonu)
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$error = "";

// ---------- SİLME ----------
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    // "AND user_id" sayesinde başkasının kıyafeti silinemez
    $result = mysqli_query($conn, "SELECT * FROM items WHERE id = $id AND user_id = $user_id");
    $item = mysqli_fetch_assoc($result);

    if ($item) {
        // Bu kıyafetin kullanıldığı kombinler de silinir (veritabanında ON DELETE CASCADE)
        mysqli_query($conn, "DELETE FROM items WHERE id = $id");

        // Fotoğraf dosyasını da sil
        if ($item['photo'] != "" && file_exists("uploads/" . $item['photo'])) {
            unlink("uploads/" . $item['photo']);
        }
    }

    header("Location: wardrobe.php");
    exit;
}

// ---------- EKLEME mi DÜZENLEME mi? ----------
$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

// Boş form için varsayılan değerler
$item = ["name" => "", "category" => "top", "color" => "Black", "season" => "all", "photo" => ""];

// Düzenleme ise kıyafeti veritabanından al
if ($id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM items WHERE id = $id AND user_id = $user_id");
    $item = mysqli_fetch_assoc($result);

    if (!$item) { // kıyafet yoksa veya başkasınınsa
        header("Location: wardrobe.php");
        exit;
    }
}

// ---------- KAYDETME ----------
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
    if ($error == "" && $_FILES['photo']['name'] != "") {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {
            $error = "Only jpg, png, gif or webp photos.";
        } else {
            // Dosyalar çakışmasın diye isim: zaman_rastgelesayı.jpg
            $photo = time() . "_" . rand(1000, 9999) . "." . $ext;

            if (!move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo)) {
                $error = "Photo could not be uploaded.";
            }
        }
    } elseif ($error == "" && $id == 0) {
        $error = "Please choose a photo.";
    }

    if ($error == "") {
        if ($id == 0) {
            mysqli_query($conn, "INSERT INTO items (user_id, name, category, color, season, photo)
                VALUES ($user_id, '$name', '$category', '$color', '$season', '$photo')");
        } else {
            mysqli_query($conn, "UPDATE items SET name = '$name', category = '$category', color = '$color',
                season = '$season', photo = '$photo' WHERE id = $id AND user_id = $user_id");

            // Fotoğraf değiştiyse eskisini sil
            if ($photo != $item['photo'] && $item['photo'] != "" && file_exists("uploads/" . $item['photo'])) {
                unlink("uploads/" . $item['photo']);
            }
        }
        header("Location: wardrobe.php");
        exit;
    }

    // Hata varsa yazılanlar formda kalsın
    $item['name'] = $_POST['name'];
    $item['category'] = $_POST['category'];
    $item['color'] = $_POST['color'];
    $item['season'] = $_POST['season'];
}

include "header.php";
?>

<h1><?php if ($id == 0) { echo "Add Item"; } else { echo "Edit Item"; } ?></h1>

<?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>

<!-- Dosya yüklemek için enctype="multipart/form-data" şart -->
<form method="post" enctype="multipart/form-data" class="form">

    <p>Name:<br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
    </p>

    <p>Category:<br>
        <select name="category" id="category">
            <option value="top">Top</option>
            <option value="bottom">Bottom</option>
            <option value="shoes">Shoes</option>
            <option value="outerwear">Outerwear</option>
            <option value="accessory">Accessory</option>
        </select>
    </p>

    <p>Color:<br>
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
    </p>

    <p>Season:<br>
        <select name="season" id="season">
            <option value="all">All seasons</option>
            <option value="spring">Spring</option>
            <option value="summer">Summer</option>
            <option value="autumn">Autumn</option>
            <option value="winter">Winter</option>
        </select>
    </p>

    <p>Photo:<br>
        <input type="file" name="photo" id="photo" accept="image/*">
    </p>

    <!-- Fotoğraf önizlemesi -->
    <?php if ($item['photo'] != "") { ?>
        <img id="preview" src="uploads/<?php echo $item['photo']; ?>">
    <?php } else { ?>
        <img id="preview" style="display: none;">
    <?php } ?>

    <p><input type="submit" value="SAVE"> <a href="wardrobe.php">Cancel</a></p>
</form>

<script>
// Seçili değerleri listelerde göster (düzenlerken eski değer seçili gelsin)
$("#category").val("<?php echo $item['category']; ?>");
$("#color").val("<?php echo $item['color']; ?>");
$("#season").val("<?php echo $item['season']; ?>");

// Fotoğraf seçilince önizleme göster
$("#photo").change(function () {
    var reader = new FileReader();
    reader.onload = function (e) {
        $("#preview").attr("src", e.target.result).show();
    };
    reader.readAsDataURL(this.files[0]);
});
</script>

</div>
</body>
</html>
