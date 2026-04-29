<?php 
require "connexion.php";
$connexion=connect_db();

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

    $sql="INSERT INTO carnet(NOM,PRENOM,NAISSANCE,VILLE) VALUES(:nom,:prenom,:naissance,:ville)";
    $stmt=$connexion->prepare($sql);
    $stmt->execute([':nom'=>$nom,':prenom'=>$prenom,':naissance'=>$naissance,':ville'=>$ville]);
    $id=$connexion->lastInsertId();
    //echo "Contact ajouté avec succès. ID: ".$id;
    header("Location:index.php");
}
}
?>

<form action="" method="post">
    <label for="nom">Nom:</label>
    <input type="text" id="nom" name="nom" required><br><br>

    <label for="prenom">Prénom:</label>
    <input type="text" id="prenom" name="prenom" required><br><br>

    <label for="naissance">Date de naissance:</label>
    <input type="date" id="naissance" name="naissance" required><br><br>

    <label for="ville">Ville:</label>
    <input type="text" id="ville" name="ville" required><br><br>

    <input type="submit" value="Ajouter">
</form>
