<?php
// wardrobe.php [Kişi 1]
// My Wardrobe: kullanıcının kıyafetlerini listeler ve filtreler.
include "db.php";

// Giriş yapılmadıysa login sayfasına gönder
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Sadece bu kullanıcının kıyafetleri, en yeniler önce
$result = mysqli_query($conn, "SELECT * FROM items WHERE user_id = $user_id ORDER BY id DESC");

include "header.php";
?>

<h1>My Wardrobe</h1>

<p><a href="item.php" class="button">+ Add Item</a></p>

<!-- Filtreler (aşağıdaki jQuery kodu çalıştırıyor) -->
<p>
    <select id="filter-category">
        <option value="">All categories</option>
        <option value="top">Top</option>
        <option value="bottom">Bottom</option>
        <option value="shoes">Shoes</option>
        <option value="outerwear">Outerwear</option>
        <option value="accessory">Accessory</option>
    </select>

    <select id="filter-color">
        <option value="">All colors</option>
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

    <select id="filter-season">
        <option value="">All seasons</option>
        <option value="spring">Spring</option>
        <option value="summer">Summer</option>
        <option value="autumn">Autumn</option>
        <option value="winter">Winter</option>
    </select>
</p>

<?php if (mysqli_num_rows($result) == 0) { ?>
    <p>Your wardrobe is empty. Add your first item!</p>
<?php } ?>

<?php while ($item = mysqli_fetch_assoc($result)) { ?>
    <!-- data-... bilgileri filtre için -->
    <div class="card" data-category="<?php echo $item['category']; ?>"
         data-color="<?php echo $item['color']; ?>" data-season="<?php echo $item['season']; ?>">

        <?php if ($item['photo'] != "") { ?>
            <img src="uploads/<?php echo $item['photo']; ?>">
        <?php } else { ?>
            <div class="no-photo">No photo</div>
        <?php } ?>

        <b><?php echo htmlspecialchars($item['name']); ?></b><br>
        <small>
            <?php echo $item['category'] . " - " . $item['color'] . " - " . $item['season']; ?>
        </small><br>

        <a href="item.php?id=<?php echo $item['id']; ?>">Edit</a>

        <form method="post" action="item.php" class="inline" onsubmit="return confirm('Delete this item?');">
            <input type="hidden" name="delete_id" value="<?php echo $item['id']; ?>">
            <button type="submit" class="small">Delete</button>
        </form>
    </div>
<?php } ?>

<script>
// Bir filtre değişince kartları göster / gizle
$("select").change(function () {
    var category = $("#filter-category").val();
    var color = $("#filter-color").val();
    var season = $("#filter-season").val();

    $(".card").each(function () {
        var show = true;

        if (category != "" && $(this).data("category") != category) show = false;
        if (color != "" && $(this).data("color") != color) show = false;
        // "all" mevsimli kıyafetler her mevsimde görünsün
        if (season != "" && $(this).data("season") != season && $(this).data("season") != "all") show = false;

        if (show) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
</script>

</div>
</body>
</html>
