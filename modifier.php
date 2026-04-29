<?php
require "connexion.php";
$connexion=connect_db();
$id=isset($_GET['id'])?(int)$_GET['id']:0;
if($id<0){
   header("Location:index.php");
    exit();
}
//charger le contact à modifier
$stmt=$connexion->prepare("SELECT * FROM carnet WHERE ID=:id");
$stmt->execute([':id'=>$id]);
$contact=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$contact){
    header("Location:index.php");
    exit();
}
if($_SERVER['REQUEST_METHOD']=="POST"){
    $nom=$_POST['nom'];
    $prenom=$_POST['prenom'];
    $naissance=$_POST['naissance'];
    $ville=$_POST['ville'];
    if(empty($nom) || empty($prenom) || empty($naissance) || empty($ville)){
        echo "Tous les champs sont obligatoires.";
        exit();
    }
    else{

    $sql="UPDATE carnet SET NOM=:nom,PRENOM=:prenom,NAISSANCE=:naissance,VILLE=:ville WHERE ID=:id";
    $stmt=$connexion->prepare($sql);
    $stmt->execute([':nom'=>$nom,':prenom'=>$prenom,':naissance'=>$naissance,':ville'=>$ville, ':id'=>$id]);
    //$last_id=$connexion->lastInsertId();
    //echo "Contact modifié avec succès. ID: ".$last_id;
    header("Location:index.php");
}
}
?>

<form action="" method="post">
    <label for="nom">Nom:</label>
    <input type="text" id="nom" value="<?=htmlspecialchars($contact['NOM']); ?>" name="nom" required><br><br>

    <label for="prenom">Prénom:</label>
    <input type="text" id="prenom" value="<?=htmlspecialchars($contact['PRENOM']); ?>" name="prenom" required><br><br>

    <label for="naissance">Date de naissance:</label>
    <input type="date" id="naissance" value="<?= htmlspecialchars($contact['NAISSANCE']); ?>" name="naissance" required><br><br>

    <label for="ville">Ville:</label>
    <input type="text" id="ville" value="<?=htmlspecialchars($contact['VILLE']); ?>" name="ville" required><br><br>

    <input type="submit" value="Modifier">
</form>