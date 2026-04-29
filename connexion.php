<?php 
require "connect.php";

function connect_db(){
    $dsn="mysql:host=".SERVER.";dbname=".BASE.";charset=utf8";
try{
    $connexion=new PDO($dsn,USER,PASSWD);
    $connexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    //printf("connexion réussie");
    return $connexion;
}
catch(PDOException $e){
    //echo "connexion échouée:".$e->getMessage();
    exit();
}
}
