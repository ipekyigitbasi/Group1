<?php
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

$sql = "SELECT COUNT(*) AS total FROM items WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_items = $row["total"];

$sql = "SELECT COUNT(*) AS total, SUM(worn_count) AS worn
        FROM outfits WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_outfits = $row["total"];
$total_worn = (int) $row["worn"];

include "header.php";
?>

<h1>Stats</h1>
<p>
    <span class="stat"><b><?php echo $total_items; ?></b><br>Items</span>
    <span class="stat"><b><?php echo $total_outfits; ?></b><br>Outfits</span>
    <span class="stat"><b><?php echo $total_worn; ?></b><br>Times worn</span>
</p>

<h2>Most worn outfits</h2>
<?php
$sql = "SELECT name, worn_count FROM outfits
        WHERE user_id = $user_id ORDER BY worn_count DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table>
          <tr><th>OUTFIT</th><th>TIMES WORN</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
              <td>".htmlspecialchars($row["name"])."</td>
              <td>".$row["worn_count"]."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No outfits yet.</p>";
}
?>

<h2>Times worn per item</h2>
<?php
$sql = "SELECT id, name FROM items WHERE user_id = $user_id ORDER BY name";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table>
          <tr><th>ITEM</th><th>GRAPH</th><th>TIMES WORN</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        $id = (int) $row["id"];

        $sql = "SELECT SUM(worn_count) AS worn FROM outfits
                WHERE user_id = $user_id
                AND (top_id = $id OR bottom_id = $id
                OR shoes_id = $id OR accessory_id = $id)";

        $item_result = mysqli_query($conn, $sql);
        $item = mysqli_fetch_assoc($item_result);
        $worn = (int) $item["worn"];

        $width = 0;
        if ($total_worn > 0) {
            $width = $worn * 100 / $total_worn;
        }

        echo "<tr>
              <td>".htmlspecialchars($row["name"])."</td>
              <td style='width:50%'><div class='bar' style='width:".$width."%'></div></td>
              <td>".$worn."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No items yet.</p>";
}
?>
</div>
</body>
</html>