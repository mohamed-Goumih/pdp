<?php
try{
     $pdo=new PDO('mysql:host=localhost;
     dbname=demo;
     charset=utf8',
     'root','');
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "connexion réussie";
    echo "<br>";
} 
catch(PDOException $e){
    echo "connexion échouée:".$e->getMessage();
}
$stmt=$pdo->prepare("SELECT * FROM produit where id=:id");
$stmt->execute([':id'=>1]);
$row=$stmt->fetch(PDO::FETCH_ASSOC);
echo $row['id']."-".$row['description']."-".$row['price']."<br>";

//insertion d'un nouveau produit
// $stmt=$pdo->prepare("INSERT INTO produit(description,price) VALUES(:description,:price)");
// $stmt->execute([':description'=>'produit 4',':price'=>400]);
// $last_id=$pdo->lastInsertId();
//echo "le dernier id inséré est:".$last_id;
//mise à jour d'un produit
// $stmt=$pdo->prepare("UPDATE produit SET price=:price ,description=:description WHERE id=:id");
// $stmt->execute([':price'=>500,':description'=>'produit 3 mis à jour', ':id'=>3]);

//suppression d'un produit
$stmt=$pdo->prepare("DELETE FROM produit WHERE id=:id");
$stmt->execute([':id'=>3]);
$pdo = null;