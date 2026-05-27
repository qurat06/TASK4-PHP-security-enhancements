<?php
include 'db.php';

if(isset($_POST['save'])){

$title = $_POST['title'];
$content = $_POST['content'];

if(empty($title) || empty($content)){
    echo "All fields are required";
}
else{

$stmt = mysqli_prepare($conn,
"INSERT INTO posts(title,content) VALUES(?,?)");

mysqli_stmt_bind_param($stmt,"ss",$title,$content);

mysqli_stmt_execute($stmt);

echo "Post Added Successfully";
}
}
?>

<form method="POST">

Title:
<input type="text" name="title"><br><br>

Content:
<textarea name="content"></textarea><br><br>

<input type="submit" name="save">

</form>