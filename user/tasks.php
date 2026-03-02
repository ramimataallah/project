<?php
include "../includes/auth.php";
include "../includes/db.php";

$user_id=$_SESSION['user_id'];

if(isset($_GET['done'])){
$id=$_GET['done'];
$conn->query("UPDATE tasks SET status='done' WHERE id=$id");
$conn->query("INSERT INTO notifications(user_id,message)
VALUES(1,'User Completed Task')");
}

$tasks=$conn->query("SELECT * FROM tasks WHERE user_id=$user_id");
?>

<?php include("../includes/navbar.php"); ?>

<div class="container">

<h2>My Tasks</h2>

<?php while($t=$tasks->fetch_assoc()){ ?>
<div class="task">
<p><?php echo $t['title']; ?></p>
<p>Status: <?php echo $t['status']; ?></p>

<?php if($t['status']=="pending"){ ?>
<a href="?done=<?php echo $t['id']; ?>">
<button>Mark Done</button>
</a>
<?php } ?>

</div>
<?php } ?>

</div>

<?php include("../includes/footer.php"); ?>