<?php 
$watended=isset($_GET['ID'])?(int)$_GET['ID']:0;
if(!empty($watended)){
    require "connexion.php";
    $connexion=connect_db();
    $stmt=$connexion->prepare("SELECT * FROM carnet WHERE ID=:id");
    $stmt->bindParam(':id',$watended,PDO::PARAM_INT);
    $stmt->execute();
    $contact=$stmt->fetch(PDO::FETCH_ASSOC);
    if($contact){
        echo "<h2>Détails du contact</h2>";
        echo "<p><strong>Nom:</strong> ".htmlspecialchars($contact['NOM'])."</p>";
        echo "<p><strong>Prénom:</strong> ".htmlspecialchars($contact['PRENOM'])."</p>";
        echo "<p><strong>Date de naissance:</strong> ".htmlspecialchars($contact['NAISSANCE'])."</p>";
        echo "<p><strong>Ville:</strong> ".htmlspecialchars($contact['VILLE'])."</p>";
        echo '<a href="index.php">Retour à la liste</a>';
    }
    else{
        echo "Contact non trouvé.";
    }
}
else{
    header("Location:index.php");
    exit();
}