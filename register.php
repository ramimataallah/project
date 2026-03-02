<?php
include "includes/db.php";

if(isset($_POST['register'])){
$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$role=$_POST['role'];

$accepted = ($role=="admin") ? 1 : 0;

$conn->query("INSERT INTO users(name,email,password,role,is_accepted)
VALUES('$name','$email','$password','$role','$accepted')");

header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Register</title>
</head>
<body>

<div class="container">
<h2>Register</h2>

<form method="POST">
<input type="text" name="name" required placeholder="Name">
<input type="email" name="email" required placeholder="Email">
<input type="password" name="password" required placeholder="Password">
<select name="role" required>
<option value="">Choose Role</option>
<option value="user">Stagiaire</option>
<option value="admin">Admin</option>
</select>
<button name="register">Register</button>
</form>
<a href="login.php">Login</a>
</div>

</body>
</html>