<?php
// outfits.php [Kişi 4]
// Saved Outfits: kayıtlı kombinler, "Worn today" ve silme.
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// ---------- "WORN TODAY" ----------
if (isset($_POST['worn_id'])) {
    $id = (int) $_POST['worn_id'];

    // Kombin bu kullanıcının mı?
    $check = mysqli_query($conn, "SELECT id FROM outfits WHERE id = $id AND user_id = $user_id");
    if (mysqli_num_rows($check) == 1) {
        mysqli_query($conn, "INSERT INTO wear_logs (outfit_id, worn_date) VALUES ($id, CURDATE())");
    }
    header("Location: outfits.php");
    exit;
}

// ---------- SİLME ----------
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    // Parçaları ve giyim kayıtları veritabanında otomatik silinir (ON DELETE CASCADE)
    mysqli_query($conn, "DELETE FROM outfits WHERE id = $id AND user_id = $user_id");
    header("Location: outfits.php");
    exit;
}

// Kombinler + kaç kez giyildikleri
$outfits = mysqli_query($conn, "SELECT outfits.id, outfits.name, COUNT(wear_logs.id) AS worn,
        MAX(wear_logs.worn_date) AS last_worn
    FROM outfits
    LEFT JOIN wear_logs ON wear_logs.outfit_id = outfits.id
    WHERE outfits.user_id = $user_id
    GROUP BY outfits.id, outfits.name
    ORDER BY outfits.id DESC");

include "header.php";
?>

<h1>Saved Outfits</h1>

<p><a href="outfit_builder.php" class="button">+ New Outfit</a></p>

<?php if (mysqli_num_rows($outfits) == 0) { ?>
    <p>No saved outfits yet.</p>
<?php } ?>

<?php while ($outfit = mysqli_fetch_assoc($outfits)) { ?>
    <div class="outfit">
        <h3><?php echo htmlspecialchars($outfit['name']); ?></h3>

        <?php
        // Bu kombinin parçaları (JOIN)
        $outfit_id = $outfit['id'];
        $items = mysqli_query($conn, "SELECT items.* FROM items
            JOIN outfit_items ON outfit_items.item_id = items.id
            WHERE outfit_items.outfit_id = $outfit_id");

        while ($item = mysqli_fetch_assoc($items)) {
            echo "<div class='small-card'>";
            if ($item['photo'] != "") {
                echo "<img src='uploads/" . $item['photo'] . "'><br>";
            } else {
                echo "<div class='no-photo'>No photo</div>";
            }
            echo htmlspecialchars($item['name']);
            echo "</div>";
        }
        ?>

        <p>
            Worn <b><?php echo $outfit['worn']; ?></b> times.
            Last worn: <?php if ($outfit['last_worn']) { echo $outfit['last_worn']; } else { echo "never"; } ?>
        </p>

        <form method="post" class="inline">
            <input type="hidden" name="worn_id" value="<?php echo $outfit['id']; ?>">
            <button type="submit">Worn today</button>
        </form>

        <form method="post" class="inline" onsubmit="return confirm('Delete this outfit?');">
            <input type="hidden" name="delete_id" value="<?php echo $outfit['id']; ?>">
            <button type="submit" class="small">Delete</button>
        </form>
    </div>
<?php } ?>

</div>
</body>
</html>
