<?php
include "db.php"; //Veritabanı bağlantısını dahil eder.
//Kullanıcının giriş yapıp yapmadığını kontrol eder.
if(!isset($_SESSION["user_id"])){
    header("Location:login.php"); //Giriş yapılmadıysa  giriş sayfasına yönlendirir.
    exit; //Kodun devamının çalışmasını durdurur.
}

$user_id = (int) $_SESSION["user_id"]; //Giriş yapan kullanıcının ID nuarasını alır.

include "header.php"; //Sitenin üst menüsünü ve ortak tasarımını dahil eder.
?>

<h1>My Wardrobe</h1>

<a href="item.php" class="button">Add Item</a> <!--Yeni kıyafet eklemek için item.php sayfasına yönelndirilir.-->

<br><br>
<!--Kategori filtresi-->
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

<?php //Veritabanındaki items tablosundan kıyafetleri getirir.
$sql = "SELECT * FROM items WHERE user_id=$user_id ORDER BY id DESC"; //WHERE ile sadece giriş yapan kullanıcının kıyafetlerini alır.
$result = mysqli_query($conn,$sql);
//Kullanıcının hiç kıyafeti yoksa ekrana mesaj yazdırır.
if(mysqli_num_rows($result)==0){
    echo "<p>Your wardrobe is empty. :( </p>";
}
//Veritabanından gelen kıyafetleri tek tek okur.
//Her kıyafeti ekranda göstermek için döngü kullanır.
while($row = mysqli_fetch_assoc($result)){
//Kıyafetin bilgilerini veritbanından alır.
//htmlspecialchars özel HTML karakterlerini güvenli hale getirir.
    $name = htmlspecialchars($row["name"],ENT_QUOTES);
    $category = htmlspecialchars($row["category"],ENT_QUOTES);
    $color = htmlspecialchars($row["color"],ENT_QUOTES);
    $season = htmlspecialchars($row["season"],ENT_QUOTES);
    $id = (int) $row["id"];
//Her kıyafet için bir kart oluşturulur.
//Kategori,renk ve mevsim bilgilerini filtreleme için saklar.
    echo "<div class='card'
    data-category='$category'
    data-color='$color'
    data-season='$season'>";
//Kıyafetin fotoğrafı olup olmadığını kontrol eder.
    if($row["photo"]!=""){
        $photo = htmlspecialchars($row["photo"],ENT_QUOTES); //Fotoğrafın dosya adını alır.
        echo "<img src='uploads/$photo'>"; //Fotoğraf varsa uploads klasöründen alır gösterir.
    }else{
        echo "<div class='no-photo'>No photo</div>"; //Fotoğraf yoksa No photo yazısını gösterir.
    }

    echo "<p>$name</p>"; //Kıyafetin adını ekrana yazdırır.
    echo "<p>$category - $color - $season</p>"; //Kategori,ren,mevsim bilgilerini gösterir.
//Edit bağlantısına basıldığında kıyafetin id numarasıyla item.php dosyasına gönderir.
    echo "<a href='item.php?id=$id'>Edit</a>";
 // Kıyafeti silmek için bir form oluşturur.
    // POST yöntemiyle bilgileri item.php sayfasına gönderir.
    // Hidden ile silinecek kıyafetin ID numarasını gizli olarak gönderir.
    // Delete butonuna basıldığında kullanıcıdan onay ister.
    echo "<form action='item.php' method='post' class='inline'>
    <input type='hidden' name='delete_id' value='$id'>
    <input type='submit' value='Delete'
    onclick=\"return confirm('Delete this item?')\">
    </form>";

    echo "</div>"; //Kıyafet kartını kapatır.
}
?>

<script>

// Kategori, renk veya mevsim seçimi değiştiğinde çalışır
$("#category, #color, #season").change(function(){

    var category = $("#category").val();// Kullanıcının seçtiği kategoriyi alır.
    var color = $("#color").val();// Kullanıcının seçtiği rengi alır.
    var season = $("#season").val(); // Kullanıcının seçtiği mevsimi alır.
   // Sayfadaki bütün kıyafet kartlarını tek tek kontrol eder.
    $(".card").each(function(){

        $(this).show();  // Başlangıçta kıyafeti gösterir.

 // Kategori seçilmişse ve kıyafetin kategorisi farklıysa gizler.
        if(category!="" && $(this).data("category")!=category){
            $(this).hide();
        }
// Renk seçilmişse ve kıyafetin rengi farklıysa gizler.
        if(color!="" && $(this).data("color")!=color){
            $(this).hide();
        }

        // Mevsim seçilmişse ve kıyafetin mevsimi farklıysa gizler.
        // All seasons olarak kaydedilen kıyafetler her mevsimde gösterilir.
        if(season!="" && $(this).data("season")!=season
        && $(this).data("season")!="all"){
           $(this).hide(); // Seçilen filtreye uymayan kıyafeti gizler.
        }

    });
});
</script>

</div>
</body>
</html>