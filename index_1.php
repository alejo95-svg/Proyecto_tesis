<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HISTORIAL_MONITOREO</title>

    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">

</head>
<style>
        body {
            background-color: #0c0c0c;
            color: #FFFFFF ;
        }

        .myTitle {
            color: aliceblue;
            font-size: 200%;
            text-align: center;
            font-weight: bold;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
            margin: 10px 0;
        }

        .rule {
            height: 1px;
            width: 100%;
            background: red;
            margin-top: 0;
        }

        #tableModal{
            color: #0c0c0c;   
        }
        
        .modal-backdrop {
             background-color: #FFFFFF ;
        }



        th
        {   
            background-color: #21BB7E;
            color: white;
            font-family: 'Arial Black';
            border: 2px solid black;
        }
        
        td
        {
            font-family: 'Comic Sans MS';
            border: 2px solid black;
        }

        tr:nth-child(even) 
        {
            background-color: #AAECD2;
        }
        
        tr:hover 
        {
            background-color: #B1DF70;
        }

</style>
<?php
        include('conexion.php');
        $ppmArray= array();
        $tempArray = array();
        $tableHead = "<table border='2' cellspacing='1' cellpadding='4'><tr><th>ID</th><th>PPM</th><th colspan='1'>TEMPERATURA [°C]</th><th>FECHA [AAAA/MM/DD]</th></tr>";
        $tableBody = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            $desiredDate = $_POST['dateRequest'];
            if (!empty($desiredDate)){
                $fragmented = explode("-", $desiredDate);
                $desiredDate = $fragmented[0] . "-" . $fragmented[1];
            }
            $mysql = "SELECT * FROM ozono WHERE date_h LIKE '%" . $desiredDate . "%'";
        }
        else{
            $currentDate = date('Y-m');
            $mysql = "SELECT * FROM ozono WHERE date_h LIKE '%" . $currentDate . "%'";
        }

        $stmt = $conn->prepare($mysql);
        $stmt->execute();

        while ($line = $stmt->fetch(PDO::FETCH_OBJ)){
            array_push($ppmArray, $line->ppm);
            array_push($tempArray, $line->temp);
            $contador = count($ppmArray, COUNT_RECURSIVE);
            $tableBody .= "<tr><td>" . $contador . "</td><td>" . $line->ppm . "</td><td >" . $line->temp . "</td><td>".$line->date_h."</td></tr>";
        }
    ?>

    <div class="myTitle">HISTORIAL MONITOREO</div>
    <hr class="rule">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-5">
            <canvas id="ppmChart" width="" height="200"></canvas>
        </div>
        <div class="col-12 col-lg-5">
            <canvas id="tempChart" width="" height="200"></canvas>
        </div>
        <div class="col-12 col-lg-4 ">
            <div class="row">
                <h6 style="margin-top:20px" class="col-12 text-center text-uppercase">HISTORICO ANALIZADOR</h6>
            </div>
            <div class="text-center">
                <form action="" method="POST" class="form-group">
                    <input style="" type="date" class="form-control " name="dateRequest" id="">
                    <button style="margin-top:20px;" name="submit" class="form control btn btn-success" type="submit">Buscar</button>
                    <button style="margin-top:20px;" type="button" class="form control btn btn-primary" data-bs-toggle="modal" data-bs-target="#tableModal">Mostrar Tabla</button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="tableModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" Style="font-family: 'Arial Black'">TABLA DE DATOS</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modalBody" class="modal-body d-flex justify-content-center">
                    <!-- reserved for the generated table -->
                </div>
                <div class="modal-footer">
                <a class="btn btn-danger" href="../OZONO/reporte.php?D=<?php echo $desiredDate ?>">PDF</a> <!-- btn btn-danger -->
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    


    <script src="node_modules/jquery/dist/jquery.slim.js"></script>
    <script src="node_modules/popper.js/dist/popper.js"></script>
    <script src="node_modules/chart.js/dist/Chart.min.js"></script>
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>

    <script>
        const ppmData = <?php echo json_encode($ppmArray) ?>;
        const tempData = <?php echo json_encode($tempArray) ?>;
        const table = "<?php echo $tableHead.$tableBody ?>";

       let divTable = document.createElement("div");
        divTable.innerHTML = table;
        divTable.className = "text-center"; 
        document.querySelector("#modalBody").appendChild(divTable);
       let samples = [];
       let dataLength = Object.keys(ppmData).length;  
       for (let i = 0; i < dataLength; i++) {
           samples.push(i+1);        
       }
        let ctx1 = document.getElementById('ppmChart').getContext('2d');
        let chart1 = new Chart(ctx1, {
            type: 'line',

            data: {
                labels: samples,
                datasets: [{
                    label: 'PPM',
                    backgroundColor: 'rgba(255, 206, 86, 0.3)',
                    borderColor: 'rgba(255, 206, 86, 1)',
                    borderWidth: 4,
                    data: ppmData 
                }],
            },
            options: {
                responsive: true,
                title: {
                    display: true,
                    fontColor: "#fff",
                    fontSize: 16,
                    fontFamily: 'Trebuchet MS',
                    text: 'PPM'
                },
                legend: {
                    labels: {
                        fontColor: "white",
                        fontSize: 15
                    }
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            fontColor: "white",
                            fontSize: 12,
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: "white",
                            fontSize: 11,
                        }
                    }]
                }
            }
        });

        let ctx2 = document.getElementById('tempChart').getContext('2d');
        let chart2 = new Chart(ctx2, {
            type: 'line',

            data: {
                labels: samples,
                datasets: [{
                    label: 'TEMPERATURA',
                    backgroundColor: 'rgba(54, 162, 235, 0.3)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 4,
                    data: tempData
                }],
            },
            options: {
                responsive: true,
                title: {
                    display: true,
                    fontColor: "#fff",
                    fontSize: 16,
                    fontFamily: 'Trebuchet MS',
                    text: 'TEMPERATURA'
                },
                legend: {
                    labels: {
                        fontColor: "white",
                        fontSize: 15
                    }
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            fontColor: "white",
                            fontSize: 12,
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: "white",
                            fontSize: 11,
                        }
                    }]
                }
            }
        });
    
    </script>   
</html>