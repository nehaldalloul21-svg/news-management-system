<?php

session_start();
include 'db.php';
if(isset($_POST['login'])){
$email = $_POST['email'];
$password = $_POST['password'];
$query = "SELECT * FROM users
WHERE email='$email'
AND password='$password'";
$result = mysqli_query($conn,$query);
if(mysqli_num_rows($result)>0){
$user = mysqli_fetch_assoc($result);
$_SESSION['user_id'] = $user['id'];
header("Location: dashboard.php");
}else{
echo "Wrong Data";
}
}

?>

<form method="POST">
<input type="email" name="email" placeholder="Email">
<br><br>
<input type="password" name="password" placeholder="Password">
<br><br>
<button name="login">Login</button>
<p>Don't have an account? <a href="register.php">Register here</a></p>
</form>
