<?php

include 'db.php';
if(isset($_POST['add'])){
$category_name = $_POST['category_name'];
$query = "INSERT INTO categories(category_name)
VALUES('$category_name')";
mysqli_query($conn,$query);
echo "Added Successfully";
}

?>

<form method="POST">
<input type="text"
name="category_name"
placeholder="Category Name">
<br><br>
<button name="add">Add Category</button>
</form>