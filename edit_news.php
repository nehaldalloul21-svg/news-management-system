<?php

include 'db.php';

$id = $_GET['id'];

$query = "SELECT * FROM news WHERE id='$id'";

$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title = $_POST['title'];

    $details = $_POST['details'];

    $update = "UPDATE news

    SET

    title='$title',
    details='$details'

    WHERE id='$id'";

    mysqli_query($conn,$update);

    header("Location: view_news.php");
}

?>

<form method="POST">

    <input type="text"

    name="title"

    value="<?php echo $row['title']; ?>">

    <br><br>

    <textarea name="details"><?php echo $row['details']; ?></textarea>

    <br><br>

    <button name="update">Update</button>

</form>