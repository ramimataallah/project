<?php
include "../includes/auth.php";
include "../includes/db.php";

if(isset($_POST['add'])){
$user_id=$_POST['user_id'];
$title=$_POST['title'];
$desc=$_POST['desc'];

$conn->query("INSERT INTO tasks(user_id,title,description,status)
VALUES('$user_id','$title','$desc','pending')");

$conn->query("INSERT INTO notifications(user_id,message)
VALUES('$user_id','New Task Assigned')");
}

$tasks=$conn->query("SELECT t.*,u.name FROM tasks t JOIN users u ON t.user_id=u.id");
?>

<?php include("../includes/navbar.php"); ?>

<div class="container">

<h2>Assign Task</h2>

<form method="POST">
<input type="number" name="user_id" placeholder="User ID" required>
<input type="text" name="title" placeholder="Task Title" required>
<textarea name="desc" placeholder="Task Description"></textarea>
<button name="add">Add Task</button>
</form>

<hr>

<?php while($t=$tasks->fetch_assoc()){ ?>
<div class="task">
<strong><?php echo $t['name']; ?></strong>
<p><?php echo $t['title']; ?></p>
<p><?php echo $t['status']; ?></p>
</div>
<?php } ?>

</div>

<?php include("../includes/footer.php"); ?>