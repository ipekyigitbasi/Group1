<?php
// outfit_builder.php [Kişi 3]
// Top + Bottom + Shoes seçip kombin kaydetme. "Random" butonu rastgele seçer.
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$error = "";

// ---------- KAYDETME ----------
if (isset($_POST['outfit_name'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['outfit_name']));
    $top = (int) $_POST['top'];
    $bottom = (int) $_POST['bottom'];
    $shoes = (int) $_POST['shoes'];

    // Seçilen 3 kıyafet bu kullanıcının mı ve doğru kategoride mi?
    $result = mysqli_query($conn, "SELECT id FROM items WHERE user_id = $user_id AND (
        (id = $top AND category = 'top') OR
        (id = $bottom AND category = 'bottom') OR
        (id = $shoes AND category = 'shoes'))");

    if ($name == "") {
        $error = "Please write an outfit name.";
    } elseif (mysqli_num_rows($result) != 3) {
        $error = "Please choose a top, a bottom and shoes.";
    } else {
        // Önce kombini kaydet, sonra parçalarını
        mysqli_query($conn, "INSERT INTO outfits (user_id, name) VALUES ($user_id, '$name')");
        $outfit_id = mysqli_insert_id($conn);

        mysqli_query($conn, "INSERT INTO outfit_items (outfit_id, item_id)
            VALUES ($outfit_id, $top), ($outfit_id, $bottom), ($outfit_id, $shoes)");

        header("Location: outfits.php");
        exit;
    }
}

include "header.php";
?>

<h1>Outfit Builder</h1>

<?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>

<!-- Önizleme: seçilen kıyafetlerin fotoğrafları buraya kopyalanır -->
<div class="preview-box">
    <b>Your outfit:</b><br>
    <span id="preview-top">Top?</span>
    <span id="preview-bottom">Bottom?</span>
    <span id="preview-shoes">Shoes?</span>
    <br>
    <button type="button" id="random">Random outfit</button>
</div>

<form method="post">

<?php
// Her kategori için kıyafetleri listele
$categories = ["top", "bottom", "shoes"];

foreach ($categories as $category) {
    echo "<h2>" . ucfirst($category) . "</h2>";

    $result = mysqli_query($conn, "SELECT * FROM items WHERE user_id = $user_id AND category = '$category'");

    if (mysqli_num_rows($result) == 0) {
        echo "<p>You have no $category. <a href='item.php'>Add one</a></p>";
    }

    while ($item = mysqli_fetch_assoc($result)) {
        // Her kıyafet bir radio butonu. Aynı name = aynı gruptan sadece bir tane seçilir
        echo "<label class='choice'>";
        echo "<input type='radio' name='$category' value='" . $item['id'] . "' required> ";
        if ($item['photo'] != "") {
            echo "<img src='uploads/" . $item['photo'] . "'><br>";
        } else {
            echo "<div class='no-photo'>No photo</div>";
        }
        echo htmlspecialchars($item['name']);
        echo "</label>";
    }
}
?>

    <p>Outfit name: <input type="text" name="outfit_name" required>
       <button type="submit">Save Outfit</button></p>
</form>

<script>
// Seçim değişince önizlemeyi güncelle
function updatePreview() {
    $("input[type=radio]:checked").each(function () {
        var category = $(this).attr("name");          // top, bottom veya shoes
        var label = $(this).parent().clone();          // seçilen kıyafetin kutusu
        label.find("input").remove();                  // radio butonu kopyalama
        $("#preview-" + category).html(label.html());
    });
}

$("input[type=radio]").change(updatePreview);

// Random: her kategoriden rastgele bir kıyafet seç
$("#random").click(function () {
    var categories = ["top", "bottom", "shoes"];

    for (var i = 0; i < categories.length; i++) {
        var options = $("input[name=" + categories[i] + "]");
        var randomIndex = Math.floor(Math.random() * options.length);
        options.eq(randomIndex).prop("checked", true);
    }

    updatePreview();
});
</script>

</div>
</body>
</html>
