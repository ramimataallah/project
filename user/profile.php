<?php
include "../includes/auth.php";
include "../includes/db.php";

$user_id = $_SESSION['user_id'];

// Fetch info from Demande si exist
$demande = $conn->query("SELECT * FROM demandes WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1")->fetch_assoc();

// Si pas de Demande, fallback to users table
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();

$name = $user['name'];
$email = $user['email'];
$photo = $user['photo'] ?: 'https://i.imgur.com/6VBx3io.png';
$universite = $demande['university'] ?? $user['universite'];
$sexe = $user['sexe'];
$nationalite = $user['nationalite'];
$ville = $user['ville'];
$adresse = $user['adresse'];
$telephone = $user['telephone'];

?>

<?php include("../includes/navbar.php"); ?>

<div class="profile-container">

<!-- Photo Center -->
<div class="profile-photo">
<img src="../<?php echo $photo; ?>" class="profile-pic">
</div>

<!-- User Info -->
<div class="profile-info">
<h2><?php echo $name; ?></h2>
<p><strong>Email:</strong> <?php echo $email; ?></p>
<?php if($sexe) echo "<p><strong>Sexe:</strong> $sexe</p>"; ?>
<?php if($nationalite) echo "<p><strong>Nationalité:</strong> $nationalite</p>"; ?>
<?php if($ville) echo "<p><strong>Ville:</strong> $ville</p>"; ?>
<?php if($adresse) echo "<p><strong>Adresse:</strong> $adresse</p>"; ?>
<?php if($telephone) echo "<p><strong>Téléphone:</strong> $telephone</p>"; ?>
<?php if($universite) echo "<p><strong>Université:</strong> $universite</p>"; ?>

<a href="edit_profile.php"><button>Edit Profile</button></a>
</div>

</div>

<?php include("../includes/footer.php"); ?>