<?php
include "../includes/auth.php";
include "../includes/db.php";

$user_id=$_SESSION['user_id'];

$d=$conn->query("SELECT * FROM demandes
WHERE user_id='$user_id'
AND status='accepted'
AND date_fin>=CURDATE()");

if($d->num_rows>0){
header("location:dashboard.php");
exit();
}

if(isset($_POST['submit'])){

$university=$_POST['university'];
$enterprise=$_POST['enterprise'];
$date_debut=$_POST['date_debut'];
$date_fin=$_POST['date_fin'];

$cv="uploads/".basename($_FILES['cv']['name']);
move_uploaded_file($_FILES['cv']['tmp_name'],"../".$cv);

$conn->query("INSERT INTO demandes
(user_id,university,enterprise,date_debut,date_fin,cv)
VALUES('$user_id','$university','$enterprise',
'$date_debut','$date_fin','$cv')");

// Update profile info
$conn->query("UPDATE users SET
universite='$university'
WHERE id='$user_id'");
}
?>

<?php include("../includes/navbar.php"); ?>

<div class="container">

<h2>Internship Demand</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="university" placeholder="University" required>
<input type="text" name="enterprise" placeholder="Enterprise" required>
<input type="date" name="date_debut" required>
<input type="date" name="date_fin" required>
<input type="file" name="cv" required>

<button name="submit">Submit</button>

</form>

</div>

<?php include("../includes/footer.php"); ?>