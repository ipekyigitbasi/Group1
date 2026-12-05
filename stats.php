<?php
// stats.php [Kişi 4]
// Stats: toplam sayılar ve her parçanın kaç kez giyildiği (CSS çubuk grafik).
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Toplam kıyafet sayısı
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM items WHERE user_id = $user_id");
$total_items = mysqli_fetch_assoc($result)['total'];

// Toplam kombin sayısı
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM outfits WHERE user_id = $user_id");
$total_outfits = mysqli_fetch_assoc($result)['total'];

// Toplam giyim sayısı
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM wear_logs
    JOIN outfits ON outfits.id = wear_logs.outfit_id WHERE outfits.user_id = $user_id");
$total_worn = mysqli_fetch_assoc($result)['total'];

// Her kıyafet kaç kez giyildi? (kıyafet -> kombin -> giyim kaydı)
// LEFT JOIN: hiç giyilmeyenler de 0 ile listelensin
$items = mysqli_query($conn, "SELECT items.name, COUNT(wear_logs.id) AS worn
    FROM items
    LEFT JOIN outfit_items ON outfit_items.item_id = items.id
    LEFT JOIN wear_logs ON wear_logs.outfit_id = outfit_items.outfit_id
    WHERE items.user_id = $user_id
    GROUP BY items.id, items.name
    ORDER BY worn DESC");

// Kategoriye göre kıyafet sayısı
$categories = mysqli_query($conn, "SELECT category, COUNT(*) AS total FROM items
    WHERE user_id = $user_id GROUP BY category");

include "header.php";
?>

<h1>Stats</h1>

<p>
    <span class="stat"><b><?php echo $total_items; ?></b><br>items</span>
    <span class="stat"><b><?php echo $total_outfits; ?></b><br>outfits</span>
    <span class="stat"><b><?php echo $total_worn; ?></b><br>times worn</span>
</p>

<h2>Times worn per item</h2>

<table>
<?php while ($item = mysqli_fetch_assoc($items)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($item['name']); ?></td>
        <td>
            <!-- Her giyim 30 piksel uzunluğunda bir çubuk -->
            <div class="bar" style="width: <?php echo $item['worn'] * 30; ?>px;"></div>
        </td>
        <td><?php echo $item['worn']; ?></td>
    </tr>
<?php } ?>
</table>

<h2>Items per category</h2>

<table>
    <tr><th>Category</th><th>Items</th></tr>
<?php while ($row = mysqli_fetch_assoc($categories)) { ?>
    <tr><td><?php echo $row['category']; ?></td><td><?php echo $row['total']; ?></td></tr>
<?php } ?>
</table>

</div>
</body>
</html>
