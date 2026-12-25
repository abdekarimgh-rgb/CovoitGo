<?php
 
 $host = "127.0.0.1";
 $port = "3307";
 $dbname = "covoitgo";

$user = "dev";
 $pass = "dev_secret_123";

 try{

    $conn = new mysqli($host, $user, $pass, $dbname, $port);

 } catch(mysqli_sql_exception $error){

    die("ERROR DE CONNEXION: ". $error->getMessage());
 }
 
?>