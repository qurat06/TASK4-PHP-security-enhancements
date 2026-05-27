<?php
$role = "admin";
?>
<style>
body{
    font-family: Arial;
    margin:40px;
    background:#f2f2f2;
}

input{
    padding:8px;
    margin:5px;
}

a{
    margin-right:10px;
}

h3{
    color:blue;
}
</style>

<a href="add.php">Add New Post</a><br><br>

<form method="GET">
<input type="text" name="search" placeholder="Search here">
<input type="submit" value="Search">
</form>

<?php
include 'db.php';

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$limit = 2;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$query = "SELECT * FROM posts 
WHERE title LIKE '%$search%' 
OR content LIKE '%$search%'
LIMIT $start,$limit";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

    echo "<h3>".$row['title']."</h3>";

    echo "<p>".$row['content']."</p>";

    echo "<a href='edit.php?id=".$row['id']."'>Edit</a>";

if($role=="admin"){
echo "<a href='delete.php?id=".$row['id']."'>Delete</a>";
}

    echo "<hr>";
}

echo "<br>";

echo "<a href='?page=1'>1</a> ";
echo "<a href='?page=2'>2</a> ";
echo "<a href='?page=3'>3</a>";
?>