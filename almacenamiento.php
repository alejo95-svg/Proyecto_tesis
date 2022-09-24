<?php
    include('conexion.php');

    $ppm = $_GET['ppm'];
    $temp = $_GET['temp'];

    $mysql = "INSERT INTO `ozono` (`ppm`, `temp`) VALUES (:ppm, :temp)";
    $stmt = $conn->prepare($mysql);
    $stmt->bindParam(':ppm', $ppm);
    $stmt->bindParam(':temp', $temp);

    if($stmt->execute()){
        echo "Guardado correcto!";
    }
    else{
        echo "Error al guardar";
    }
?>