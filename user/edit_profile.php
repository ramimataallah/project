<?php
include "../includes/auth.php";
include "../includes/db.php";

$user_id = $_SESSION['user_id'];

$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
$demande = $conn->query("SELECT * FROM demandes WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1")->fetch_assoc();

if(isset($_POST['update'])){

$name=$_POST['name'];
$email=$_POST['email'];
$sexe=$_POST['sexe'];
$nationalite=$_POST['nationalite'];
$ville=$_POST['ville'];
$adresse=$_POST['adresse'];
$telephone=$_POST['telephone'];
$universite=$_POST['universite'];

$photo=$user['photo'];

if(isset($_FILES['photo']) && $_FILES['photo']['name']!=""){
    $photo="uploads/".basename($_FILES['photo']['name']);
    move_uploaded_file($_FILES['photo']['tmp_name'],"../".$photo);
}

// Update users table
$conn->query("UPDATE users SET
name='$name',
email='$email',
sexe='$sexe',
nationalite='$nationalite',
ville='$ville',
adresse='$adresse',
telephone='$telephone',
photo='$photo',
universite='$universite'
WHERE id='$user_id'");

header("location:profile.php");
exit();
}
?>

<?php include("../includes/navbar.php"); ?>

<div class="profile-container">

<h2>Edit Profile</h2>

<form method="POST" enctype="multipart/form-data">

<label for="photo">
<img src="../<?php echo $user['photo'] ?: 'https://i.imgur.com/6VBx3io.png'; ?>"
class="profile-pic">
</label>
<input type="file" name="photo" id="photo" hidden>

<input type="text" name="name" placeholder="Name" value="<?php echo $user['name']; ?>" required>
<input type="email" name="email" placeholder="Email" value="<?php echo $user['email']; ?>" required>

<select name="sexe">
<option value="">Sexe</option>
<option value="Homme" <?php if($user['sexe']=="Homme") echo "selected"; ?>>Homme</option>
<option value="Femme" <?php if($user['sexe']=="Femme") echo "selected"; ?>>Femme</option>
</select>

<input type="text" name="nationalite" placeholder="Nationalité" value="<?php echo $user['nationalite']; ?>">
<input type="text" name="ville" placeholder="Ville" value="<?php echo $user['ville']; ?>">
<textarea name="adresse" placeholder="Adresse"><?php echo $user['adresse']; ?></textarea>
<input type="text" name="telephone" placeholder="Téléphone" value="<?php echo $user['telephone']; ?>">

<input type="text" name="universite" placeholder="Université" value="<?php echo $universite; ?>">

<button name="update">Save Changes</button>
</form>

</div>

<?php include("../includes/footer.php"); ?>