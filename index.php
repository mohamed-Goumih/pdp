
<?php 
require "connexion.php";
$connexion=connect_db();

$sql="SELECT * FROM carnet ORDER BY NOM,PRENOM";
// foreach($connexion->query($sql) as $row){
//     echo $row['ID']."-".$row['NOM']."-".$row['PRENOM']."-"
//     .$row['NAISSANCE']."-".$row['VILLE']."<br>";
// }

$stmt=$connexion->prepare($sql);
$stmt->execute();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de carnet d'adresses</title>
    <head>
    <link rel="stylesheet" href="style.css">
</head>
</head>
<body>
<form action="search.php" method="get">
  <select name="ID" >
    <?php 
    $sql="SELECT DISTINCT PRENOM FROM carnet ORDER BY PRENOM";
    foreach($connexion->query($sql) as $row){
        echo "<option value='".$row['ID']."'>".$row['PRENOM']."</option>";
    }
    ?>
  </select>
    <input type="submit" value="Rechercher">
</form>

    <h1>carnet d'adresses</h1>
    <a href="ajouter.php">➕Ajouter un contact</a>
    <table>
        <tr>
            <th>ID</th>
            <th>NOM</th>
            <th>PRENOM</th>
            <th>NAISSANCE</th>
            <th>VILLE</th>
            <th>Actions</th>
        </tr>
        <?php 
        while($row=$stmt->fetch(PDO::FETCH_ASSOC)){
    echo "<tr>
    <td>".$row['ID']."</td>
    <td>".$row['NOM']."</td>
    <td>".$row['PRENOM']."</td>
    <td>".$row['NAISSANCE']."</td>
    <td>".$row['VILLE']."</td>
    <td>
    <a href='modifier.php?id=".$row['ID']."'>✏️Modifier</a> | <a href='supprimer.php?id=".$row['ID']."' 
    onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?');\">🗑️Supprimer</a>
    
    </td>
    </tr>";
}
        ?>
    </table>
</body>
</html>



