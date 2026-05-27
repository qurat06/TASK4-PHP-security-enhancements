<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM posts WHERE id=$id");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$title = $_POST['title'];

if(empty($title)){
    echo "Title cannot be empty";
}
else{

$stmt = mysqli_prepare($conn,
"UPDATE posts SET title=? WHERE id=?");

mysqli_stmt_bind_param($stmt,"si",$title,$id);

mysqli_stmt_execute($stmt);

header("Location:index.php");
}
}
?>

<form method="POST">

<input type="text"
name="title"
value="<?php echo $row['title']; ?>">

<input type="submit"
name="update"
value="Update">

</form>