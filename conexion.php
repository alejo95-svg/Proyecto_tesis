<?php

$host = "localhost";
$dbname = "ozono";
$user = "root";
$password = "";

try{
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    echo "conexion ok";
    }
catch(Exception $e){
    die('Error: ' . $e->GetMessage());
}
?>