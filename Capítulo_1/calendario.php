<?php
    function linha($semana){
        echo "<tr>";
        for ($i = 0; $i <= 6; $i++) {
            if (isset($semana[$i])) {
                echo "<td>{$semana[$i]}</td>";
            } else {
                echo "<td></td>";
            }
        }
        echo "</tr>";
    }

    function calendario(){
        $dia = 1;
        $semana = array();
        while ($dia <= 31) {
            array_push($semana, $dia);
            if (count($semana) == 7) {
                linha($semana);
                $semana = array();
            }
            $dia++;
        }
        linha($semana);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dia <?php echo date('d'); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">   
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .calendar-table th,
        .calendar-table td {
            text-align: center;
            width: 40px;
            height: 40px;
        }
    </style>
</head>
<body class="bg-light text-dark">
    <div class="container my-4">
        <h1 class="text-center mb-4">Estamos em <?php echo date('Y'); ?></h1>
        <p class="text-center">
            Agora são <?php echo date('H'); ?> horas e <?php echo date('i'); ?> minutos.
        </p>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-4">
            <?php 
                for($m=1;$m<=24;$m++){
                    echo '<div class="col"><div class="card shadow-sm">';
                    echo '<div class="card-body">';
                    echo '<h5 class="card-title text-center">'.date("F", mktime(0, 0, 0, $m, 1)).'</h5>';
                    echo '<table class="table table-bordered calendar-table">';
                    echo '<thead class="table-light"><tr>
                            <th>Dom</th>
                            <th>Seg</th>
                            <th>Ter</th>
                            <th>Qua</th>
                            <th>Qui</th>
                            <th>Sex</th>
                            <th>Sab</th>
                          </tr></thead><tbody>';
                    $data = mktime(0, 0, 0, $m, 1, date("Y"));
                    $numDaSemana = date("w", $data);
                    $ultimoDiaMes = date("t", $data);
                    $dia = 1;
                    for ($i = 0; $i < 6; $i++){
                        echo "<tr>";
                        for ($j = 0; $j < 7; $j++){
                            if($dia <= $ultimoDiaMes){
                                if($numDaSemana == $j && $i == 0){
                                    echo "<td><button class='btn btn-sm btn-outline-primary w-100' data-mes='$m'>$dia</button></td>";
                                    $dia++;
                                }
                                elseif ($numDaSemana >= $j && $i == 0){
                                    echo "<td></td>";
                                }
                                elseif ($numDaSemana <= $j && $i == 0){
                                    echo "<td><button class='btn btn-sm btn-outline-primary w-100' data-mes='$m'>$dia</button></td>";
                                    $dia++;
                                }
                                elseif (($i != 0) && ($dia <= $ultimoDiaMes)){
                                    echo "<td><button class='btn btn-sm btn-outline-primary w-100' data-mes='$m'>$dia</button></td>";
                                    $dia++;
                                }   
                            } else {
                                echo '<td></td>';
                            }
                        }
                        /*if (($dia > $ultimoDiaMes)){
                            break;
                        }*/
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                    echo '</div></div></div>'; // fecha card e coluna
                }
            ?>
        </div>
    </div>
    <!-- Bootstrap JS (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).on('click', 'button', function() {
            alert('Você clicou no dia: ' + $(this).text() + ' | ' + $(this).data('mes'));
            var dia = $(this).text();
            var mes = $(this).data('mes'); // se estiver usando data-mes nos botões
            window.location.href = 'Hello_Word.php?dia=' + dia + '&mes=' + mes;
        });
    </script>
</body>
</html>