<?php
include "../includes/auth.php";
include "../includes/db.php";

$id=$_SESSION['user_id'];

$notif=$conn->query("SELECT * FROM notifications 
WHERE user_id=$id ORDER BY created_at DESC");
?>

<?php include("../includes/navbar.php"); ?>

<div class="container">
<h2>Notifications</h2>

<?php while($n=$notif->fetch_assoc()){ ?>

<div style="background:rgba(255,255,255,0.3);
padding:10px;
margin:10px 0;
border-radius:8px;">

<?php echo $n['message']; ?><br>
<small><?php echo $n['created_at']; ?></small>

</div>

<?php } ?>

</div>

<?php include("../includes/footer.php"); ?>