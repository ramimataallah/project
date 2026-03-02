<?php
include "../includes/auth.php";
include "../includes/db.php";

$admin_id = $_SESSION['user_id'];
$admin = $conn->query("SELECT * FROM users WHERE id=$admin_id")->fetch_assoc();

// Handle Update
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $photo = $admin['photo'];

    // Upload new photo if selected
    if(isset($_FILES['photo']) && $_FILES['photo']['name']!=""){
        $photo = "uploads/".basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "../".$photo);
    }

    $conn->query("UPDATE users SET 
        name='$name',
        email='$email',
        photo='$photo'
        WHERE id=$admin_id");

    // Refresh admin info
    header("location:profile.php");
}
?>

<?php include("../includes/navbar.php"); ?>

<div class="profile-container">

<form method="POST" enctype="multipart/form-data">

<!-- Profile Photo Center -->
<label for="photo">
<img src="../<?php echo $admin['photo']?$admin['photo']:'https://i.imgur.com/6VBx3io.png'; ?>" 
     class="profile-pic">
</label>
<input type="file" name="photo" id="photo" hidden>

<!-- Name & Email -->
<h3><?php echo $admin['name']; ?></h3>

<input type="text" name="name" value="<?php echo $admin['name']; ?>" required>
<input type="email" name="email" value="<?php echo $admin['email']; ?>" required>

<!-- Role Display (readonly) -->
<input type="text" value="<?php echo ucfirst($admin['role']); ?>" readonly>

<!-- Update Button -->
<button name="update">Update Profile</button>

</form>

</div>

<?php include("../includes/footer.php"); ?>