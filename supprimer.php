<?php
require "connexion.php";
$connexion=connect_db();
$id=isset($_GET['id'])?(int)$_GET['id']:0;
if($id<0){
   header("Location:index.php");
    exit();
}
//charger le contact à supprimer
$stmt=$connexion->prepare("SELECT * FROM carnet WHERE ID=:id");
$stmt->execute([':id'=>$id]);
$contact=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$contact){
    header("Location:index.php");
    exit();
}
//supprimer le contact
$sql="DELETE FROM carnet WHERE ID=:id";
$stmt=$connexion->prepare($sql);
$stmt->execute([':id'=>$id]);

//$last_id=$connexion->lastInsertId();
//echo "Contact supprimé avec succès. ID: ".$id;
header("Location:index.php");
exit();
?>