<?php
include "../includes/auth.php";
include "../includes/db.php";

$res=$conn->query("SELECT demandes.id,demandes.university,demandes.cv_file,users.name,users.email,demandes.status FROM demandes JOIN users ON demandes.user_id=users.id");

while($d=$res->fetch_assoc()){
echo $d['name']." - ".$d['university']." | Status: ".$d['status'];
if($d['status']=="pending"){
echo " <a href='?accept=".$d['id']."'>Accept</a>";
echo " <a href='?refuse=".$d['id']."'>Refuse</a>";
}
echo "<br>";
}

if(isset($_GET['accept'])){
$id=$_GET['accept'];
$conn->query("UPDATE demandes SET status='accepted' WHERE id=$id");
$conn->query("INSERT INTO notifications(user_id,message) VALUES ((SELECT user_id FROM demandes WHERE id=$id),'Your stage request is accepted')");
header("location:demandes.php");
}
if(isset($_GET['refuse'])){
$id=$_GET['refuse'];
$conn->query("UPDATE demandes SET status='refused' WHERE id=$id");
$conn->query("INSERT INTO notifications(user_id,message) VALUES ((SELECT user_id FROM demandes WHERE id=$id),'Your stage request is refused')");
header("location:demandes.php");
}