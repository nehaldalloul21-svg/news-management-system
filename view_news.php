<?php

include 'db.php';

$query = "SELECT * FROM news

WHERE status='active'";

$result = mysqli_query($conn,$query);

?>

<table border="1">

<tr>

<th>Title</th>

<th>Details</th>

<th>Image</th>

<th>Edit</th>

<th>Delete</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['details']; ?></td>

<td>

<img
src="uploads/<?php echo $row['image']; ?>"
width="100">

</td>

<td>

<a href="edit_news.php?id=<?php echo $row['id']; ?>">

Edit

</a>

</td>

<td>

<a href="delete_news.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>