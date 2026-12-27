<?php
 
$env = parse_ini_file( __DIR__ . "/../.env");

 $host = $env["DB_HOST"];
 $port = $env["DB_PORT"];
 $dbname = $env["DB_NAME"];

   $user = $env["DB_USER"];
   $pass = $env["DB_PASSWORD"];

 try{

    $conn = new mysqli($host, $user, $pass, $dbname, (int)$port);

 } catch(mysqli_sql_exception $error){

    die("ERROR DE CONNEXION: ". $error->getMessage());
 }
 
?>