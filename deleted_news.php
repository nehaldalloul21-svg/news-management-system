<?php

include 'db.php';

$query = "SELECT * FROM news

WHERE status='deleted'";

$result = mysqli_query($conn,$query);

?>

<table border="1">

<tr>

<th>Title</th>

<th>Details</th>

<th>Image</th>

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

</tr>

<?php } ?>

</table>