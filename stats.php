<?php
// stats.php [Kişi 4]
// Stats: toplam sayılar, kombinlerin ve kıyafetlerin kaç kez giyildiği.
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Toplam kıyafet sayısı (COUNT)
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM items WHERE user_id = $user_id");
$row = mysqli_fetch_assoc($result);
$total_items = $row["total"];

// Toplam kombin sayısı (COUNT) ve toplam giyilme (SUM)
$result = mysqli_query($conn, "SELECT COUNT(*) AS total, SUM(worn_count) AS worn
    FROM outfits WHERE user_id = $user_id");
$row = mysqli_fetch_assoc($result);
$total_outfits = $row["total"];
$total_worn = (int) $row["worn"]; // hiç kombin yoksa SUM boş gelir, (int) ile 0 yapıyoruz

include "header.php";
?>

<h1>Stats</h1>

<p>
    <span class="stat"><b><?php echo $total_items; ?></b><br>items</span>
    <span class="stat"><b><?php echo $total_outfits; ?></b><br>outfits</span>
    <span class="stat"><b><?php echo $total_worn; ?></b><br>times worn</span>
</p>

<h2>Most worn outfits</h2>

<?php
$result = mysqli_query($conn, "SELECT * FROM outfits WHERE user_id = $user_id ORDER BY worn_count DESC");

if (mysqli_num_rows($result) == 0) {
    echo "<p>No outfits yet.</p>";
} else {
    echo "<table>
    <tr>
        <th>OUTFIT</th>
        <th>TIMES WORN</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>" . htmlspecialchars($row["name"]) . "</td>
            <td>" . $row["worn_count"] . "</td>
        </tr>";
    }

    echo "</table>";
}
?>

<h2>Times worn per item</h2>

<?php
$result = mysqli_query($conn, "SELECT * FROM items WHERE user_id = $user_id ORDER BY name");

if (mysqli_num_rows($result) == 0) {
    echo "<p>No items yet.</p>";
} else {
    echo "<table>
    <tr>
        <th>ITEM</th>
        <th></th>
        <th>TIMES WORN</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row["id"];

        // Bu kıyafetin içinde olduğu kombinlerin giyilme sayılarını topla
        $worn_result = mysqli_query($conn, "SELECT SUM(worn_count) AS worn FROM outfits
            WHERE top_id = $id OR bottom_id = $id OR shoes_id = $id");
        $worn_row = mysqli_fetch_assoc($worn_result);
        $worn = (int) $worn_row["worn"];

        // Her giyilme 30 piksel uzunluğunda bir çubuk
        echo "<tr>
            <td>" . htmlspecialchars($row["name"]) . "</td>
            <td><div class='bar' style='width: " . ($worn * 30) . "px;'></div></td>
            <td>" . $worn . "</td>
        </tr>";
    }

    echo "</table>";
}
?>

</div>
</body>
</html>
