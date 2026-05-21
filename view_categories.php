<?php

include 'db.php';
$query = "SELECT * FROM categories";
$result = mysqli_query($conn,$query);

?>

<table border="1">

<tr>
<th>ID</th>
<th>Category Name</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['category_name']; ?></td>
</tr>

<?php } ?>

</table>