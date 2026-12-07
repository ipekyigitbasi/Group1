<?php
// outfits.php [Kişi 4]
// Saved Outfits: kayıtlı kombinler tablo olarak, "Worn today" ve silme.
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// ---------- "WORN TODAY": giyilme sayısını 1 artır ----------
if (isset($_POST['worn_id'])) {
    $id = (int) $_POST['worn_id'];
    // "AND user_id" sayesinde sadece kendi kombinini değiştirebilir
    mysqli_query($conn, "UPDATE outfits SET worn_count = worn_count + 1 WHERE id = $id AND user_id = $user_id");
    header("Location: outfits.php");
    exit;
}

// ---------- SİLME ----------
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM outfits WHERE id = $id AND user_id = $user_id");
    header("Location: outfits.php");
    exit;
}

include "header.php";
?>

<h1>Saved Outfits</h1>

<p><a href="outfit_builder.php" class="button">+ New Outfit</a></p>

<?php
$result = mysqli_query($conn, "SELECT * FROM outfits WHERE user_id = $user_id ORDER BY id DESC");

if (mysqli_num_rows($result) == 0) {
    echo "<p>No saved outfits yet.</p>";
} else {
    echo "<table>
    <tr>
        <th>OUTFIT</th>
        <th>TOP</th>
        <th>BOTTOM</th>
        <th>SHOES</th>
        <th>WORN</th>
        <th></th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td><b>" . htmlspecialchars($row["name"]) . "</b></td>";

        // Kombinin üç parçasını sırayla göster
        $pieces = [$row["top_id"], $row["bottom_id"], $row["shoes_id"]];

        foreach ($pieces as $item_id) {
            $item_result = mysqli_query($conn, "SELECT * FROM items WHERE id = $item_id");
            $item = mysqli_fetch_assoc($item_result);

            echo "<td>";
            if ($item["photo"] != "") {
                echo "<img src='uploads/" . $item["photo"] . "' class='thumb'><br>";
            }
            echo htmlspecialchars($item["name"]);
            echo "</td>";
        }

        echo "<td>" . $row["worn_count"] . " times</td>";

        // Butonlar
        echo "<td>";
        echo "<form method='post' class='inline'>
                <input type='hidden' name='worn_id' value='" . $row["id"] . "'>
                <input type='submit' value='Worn today'>
              </form> ";
        echo "<form method='post' class='inline' onsubmit=\"return confirm('Delete this outfit?');\">
                <input type='hidden' name='delete_id' value='" . $row["id"] . "'>
                <input type='submit' value='Delete' class='small'>
              </form>";
        echo "</td>";

        echo "</tr>";
    }

    echo "</table>";
}
?>

</div>
</body>
</html>
