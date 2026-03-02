<?php
session_start();
include "includes/db.php";

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$q=$conn->query("SELECT * FROM users WHERE email='$email'");
if($q->num_rows>0){
$user=$q->fetch_assoc();
if(password_verify($password,$user['password'])){
$_SESSION['user_id']=$user['id'];
$_SESSION['role']=$user['role'];

if($user['role']=="admin"){
header("location:admin/dashboard.php");
}
else{

$id=$user['id'];

$d=$conn->query("SELECT * FROM demandes 
WHERE user_id=$id 
AND date_fin>=CURDATE() 
AND status='accepted'");

if($d->num_rows>0){
header("location:user/dashboard.php");
}else{
header("location:user/demande.php");
}

}
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Login</title>
</head>
<body>
<div class="container">
<h2>Login</h2>
<form method="POST">
<input type="email" name="email" required placeholder="Email">
<input type="password" name="password" required placeholder="Password">
<button name="login">Login</button>
</form>
<a href="register.php">Register</a>
</div>
</body>
</html>