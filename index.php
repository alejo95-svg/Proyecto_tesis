<?php
/* include('almacenamiento.php'); */
if(isset($_GET['ppm']) && isset($_GET['temp'])){
    $ppm = $_GET['ppm'];
    $temp = $_GET['temp'];
}
$ppm = 25;
$temp = 32.5;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>OZONO</title>

    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">

</head>

<!-- <a class="btn btn-success" href="../OZONO/index_1.php">HISTORIAL</a> --> <!-- btn btn-danger -->
<style>
body{
    background-color: black;
    color: white;
}
.display{  
    width : 500px;
}

</style>
<body class="container-fluid">
    
<div class="row">
    <h1 class="text-center">ANALIZADOR DE OZONO</h1><p>
    </div>
    <p><div class="row">
    <p><h1 class="text-left">PPM</h1>
    <p><div class="display">
        <div class="col-sm-12">
        <div  id="Dppm"></div><p>
        </div>
    </div>  
</div>
    <p><div class="row">
    <p><h1 class="text-left">TEMPERATURA [°C]</h1>
    <p><div class="display">
        <div class="col">
        <div id="Dtemp"></div>
    </div>
</div>  
    </div>
    <p><div class="row">
    <p><div class="text-left">
        <a class="btn btn-success" href="../OZONO/index_1.php">HISTORIAL</a>
         </div>
    </div>  
</div>

<script src="//ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
<script src="sevenSeg.js"></script>
<script>
let ppm = <?php echo $ppm;?>;
let temp = <?php echo $temp;?>;

$("#Dppm").sevenSeg({ digits: 5, value: ppm, colorOff: "#322200", colorOn: "orange", slant: 0});
$("#Dtemp").sevenSeg({ digits: 5, value: temp, colorOff: "#322200", colorOn: "orange", slant: 0});

</script>
</body>

<meta http-equiv="refresh" content="5">

</html>