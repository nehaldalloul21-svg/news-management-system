<?php

session_start();
if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

?>

<h1>Dashboard</h1>

<a href="add_category.php">Add Category</a>
<br><br>
<a href="view_categories.php">View Categories</a>
<br><br>
<a href="add_news.php">Add News</a>
<br><br>
<a href="view_news.php">View News</a>
<br><br>
<a href="deleted_news.php">Deleted News</a>
<br><br>
<a href="logout.php">Logout</a>