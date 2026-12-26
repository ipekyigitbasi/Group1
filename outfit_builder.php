<?php
// outfit_builder.php [Kişi 3]
// Outfit Builder: listelerden bir Top, bir Bottom ve bir Shoes seçip kombini kaydeder.
include "db.php";   // veritabanına bağlanır ($conn) ve session_start() yapar

// Giriş yapılmadıysa login sayfasına gönder
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];   // giriş yapan kullanıcının numarası
$error = "";                       // hata mesajı başta boş


// ---------- KAYDETME (Save Outfit butonuna basıldıysa) ----------
if (isset($_POST['outfit_name'])) {
    // isimde ' işareti olursa SQL bozulmasın diye
    $name = mysqli_real_escape_string($conn, $_POST['outfit_name']);
    $top = (int) $_POST['top'];         // seçilen kıyafetlerin id numaraları
    $bottom = (int) $_POST['bottom'];
    $shoes = (int) $_POST['shoes'];

    // Seçilen 3 kıyafet gerçekten bu kullanıcının mı ve doğru kategoride mi?
    $result = mysqli_query($conn, "SELECT id FROM items WHERE user_id=$user_id AND (
        (id=$top AND category='top') OR (id=$bottom AND category='bottom') OR (id=$shoes AND category='shoes'))");

    if (mysqli_num_rows($result) == 3) {   // üçü de doğruysa kaydet (0 kez giyildi)
        mysqli_query($conn, "INSERT INTO outfits (user_id, name, top_id, bottom_id, shoes_id, worn_count)
            VALUES ($user_id, '$name', $top, $bottom, $shoes, 0)");
        header("Location: outfits.php");   // kaydedince Saved Outfits'e git
        exit;
    } else {
        $error = "Please choose a top, a bottom and shoes.";
    }
}

include "header.php";   // menü
?>

<h1>Outfit Builder</h1>

<p class="error"><?php echo $error; ?></p>

<form method="post">
    <table>
        <?php
        // Her kategori için bir liste (select): Top, Bottom, Shoes
        $categories = ["top", "bottom", "shoes"];

        foreach ($categories as $category) {
            echo "<tr><td>" . strtoupper($category) . "</td><td>";

            // Bu kategorideki kıyafetleri getir
            $result = mysqli_query($conn, "SELECT * FROM items WHERE user_id=$user_id AND category='$category'");

            if (mysqli_num_rows($result) == 0) {   // bu kategoride kıyafet yoksa
                echo "You have no $category. <a href='item.php'>Add one</a>";
            } else {
                // name='top' / 'bottom' / 'shoes': PHP seçilen kıyafetin id'sini bu isimle alıyor
                echo "<select name='$category' required>";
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
