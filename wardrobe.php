<?php
include "db.php"; 

if(!isset($_SESSION["user_id"])){
    header("Location:login.php"); 
    exit; 
}

$user_id = (int) $_SESSION["user_id"]; 

include "header.php";
?>

<h1>My Wardrobe</h1>

<a href="item.php" class="button">Add Item</a> 

<br><br>

<select id="category">
    <option value="">All Categories</option>
    <option value="top">Top</option>
    <option value="bottom">Bottom</option>
    <option value="shoes">Shoes</option>
    <option value="outerwear">Outerwear</option>
    <option value="accessory">Accessory</option>
</select>

<select id="color">
    <option value="">All Colors</option>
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

<select id="season">
    <option value="">All Seasons</option>
    <option value="spring">Spring</option>
    <option value="summer">Summer</option>
    <option value="autumn">Autumn</option>
    <option value="winter">Winter</option>
</select>
<br><br>

<?php 
$sql = "SELECT * FROM items WHERE user_id=$user_id ORDER BY id DESC"; 
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){
    echo "<p>Your wardrobe is empty. :( </p>";
}

while($row = mysqli_fetch_assoc($result)){

    $name = htmlspecialchars($row["name"],ENT_QUOTES);
    $category = htmlspecialchars($row["category"],ENT_QUOTES);
    $color = htmlspecialchars($row["color"],ENT_QUOTES);
    $season = htmlspecialchars($row["season"],ENT_QUOTES);
    $id = (int) $row["id"];

    echo "<div class='card'
    data-category='$category'
    data-color='$color'
    data-season='$season'>";

    if($row["photo"]!=""){
        $photo = htmlspecialchars($row["photo"],ENT_QUOTES); 
        echo "<img src='uploads/$photo'>"; 
    }else{
        echo "<div class='no-photo'>No photo</div>"; 
    }

    echo "<p>$name</p>"; 
    echo "<p>$category - $color - $season</p>"; 
    echo "<a href='item.php?id=$id'>Edit</a>";
    echo "<form action='item.php' method='post' class='inline'>
    <input type='hidden' name='delete_id' value='$id'>
    <input type='submit' value='Delete'
    onclick=\"return confirm('Delete this item?')\">
    </form>";

    echo "</div>"; 
}
?>

<script>


$("#category, #color, #season").change(function(){

    var category = $("#category").val();
    var color = $("#color").val();
    var season = $("#season").val();

    $(".card").each(function(){

        $(this).show();  

        if(category!="" && $(this).data("category")!=category){
            $(this).hide();
        }

        if(color!="" && $(this).data("color")!=color){
            $(this).hide();
        }

        if(season!="" && $(this).data("season")!=season
        && $(this).data("season")!="all"){
           $(this).hide(); 
        }

    });
});
</script>
</div>
</body>
</html>