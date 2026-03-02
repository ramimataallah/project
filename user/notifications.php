<?php
include "../includes/auth.php";
include "../includes/db.php";

$user_id = $_SESSION['user_id'];
$notif = $conn->query("SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY id DESC");
$conn->query("UPDATE notifications SET is_read=1 WHERE user_id='$user_id'");
?>

<?php include("../includes/navbar.php"); ?>

<div class="container" style="width:400px;margin:auto;">
<h2>Notifications</h2>

<div class="notif-box">
<ul>
<?php
if($notif->num_rows>0){
    while($n=$notif->fetch_assoc()){
        echo '<li>'.$n['message'].'</li>';
    }
}else{
    echo '<li>No Notifications</li>';
}
?>
</ul>
</div>

</div>

<?php include("../includes/footer.php"); ?>