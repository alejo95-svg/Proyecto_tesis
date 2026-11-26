<?php
require_once __DIR__ . '/load_env.php';
load_env(__DIR__ . '/.env');

$host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
$dbname = getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'ozono';
$user = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';

try{
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    echo "conexion ok";
    }
catch(Exception $e){
    die('Error: ' . $e->GetMessage());
}
?>
