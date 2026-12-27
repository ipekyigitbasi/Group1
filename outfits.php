<?php
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

if (isset($_POST["worn_id"])) {
    $id = (int) $_POST["worn_id"];
    $sql = "UPDATE outfits SET worn_count = worn_count + 1
            WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
    header("Location: outfits.php");
    exit;
}

if (isset($_POST["delete_id"])) {
    $id = (int) $_POST["delete_id"];
    $sql = "DELETE FROM outfits WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
    header("Location: outfits.php");
    exit;
}

include "header.php";
?>

<h1>Saved Outfits</h1>
<p><a href="outfit_builder.php" class="button">+ New Outfit</a></p>

<?php
$sql = "SELECT * FROM outfits WHERE user_id = $user_id ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table>
          <tr>
              <th>OUTFIT</th>
              <th>TOP</th>
              <th>BOTTOM</th>
              <th>SHOES</th>
              <th>ACCESSORY</th>
              <th>WORN</th>
              <th>ACTIONS</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        $id = (int) $row["id"];
        echo "<tr><td>".htmlspecialchars($row["name"])."</td>";

        $pieces = [$row["top_id"], $row["bottom_id"],
                   $row["shoes_id"], $row["accessory_id"]];

        for ($i = 0; $i < count($pieces); $i++) {

            if ($pieces[$i] === null) {
                echo "<td>None</td>";
                continue;
            }

            $item_id = (int) $pieces[$i];
            $sql = "SELECT name, photo FROM items
                    WHERE id = $item_id AND user_id = $user_id";
            $item_result = mysqli_query($conn, $sql);
            $item = mysqli_fetch_assoc($item_result);

            echo "<td>";
            if ($item) {
                if ($item["photo"] != "") {
                    $photo = htmlspecialchars($item["photo"], ENT_QUOTES, "UTF-8");
                    echo "<img class='thumb' src='uploads/".$photo."' alt=''><br>";
                }
                echo htmlspecialchars($item["name"]);
            } else {
                echo "Unavailable";
            }
            echo "</td>";
        }

        echo "<td>".$row["worn_count"]."</td>";
        ?>
        <td>
            <form method="post" class="inline">
                <input type="hidden" name="worn_id" value="<?php echo $id; ?>">
                <input type="submit" value="Worn Today">
            </form>
            <form method="post" class="inline" onsubmit="return confirm('Delete this outfit?')">
                <input type="hidden" name="delete_id" value="<?php echo $id; ?>">
                <input type="submit" value="Delete" class="small">
            </form>
        </td>
        </tr>
        <?php
    }
    echo "</table>";
} else {
    echo "<p>No saved outfits yet.</p>";
}
?>
</div>
</body>
</html>