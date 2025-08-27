<?php
    //https://www.kufunda.net/publicdocs/Desenvolvimento%20web%20com%20PHP%20e%20MySQL%20(Evaldo%20Junior%20Bento).pdf
    //https://www.ouka.com.br/carol/e-book/programacao-web/html/apostilas-html/php-com-laravel.pdf
    //https://monografias.ufop.br/bitstream/35400000/3412/6/MONOGRAFIA_FrameworkLaravelEstudo.pdf
    
    echo "Hoje é dia " . date('d/m/Y')."<br><br>";
    echo " agora são " . date('H:i:s')."<br><br>";
    /*$dataInicio = '2025-07-01';
    $dataFim = '2025-07-10';

    $timestampInicio = strtotime($dataInicio);
    $timestampFim = strtotime($dataFim);

    while ($timestampInicio <= $timestampFim) {
        echo date('l/d/m/Y', $timestampInicio) . "<br>";
        $timestampInicio = strtotime('+1 day', $timestampInicio);
    }
    $arry = array([1, 2, 3], [4, 5, 6], [7,8,9]);

    var_dump($arry);*/

    /*for($x=0;$x<=2;$x++){
        for($y=0;$y<=2;$y++){
            echo "<br>X = ".$x." Y = ".$y." Matriz = ".$arry[$x][$y]."<br>";
        }
    }*/

    /*for($x=0;$x<=2;$x++){
        for($y=0;$y<=2;$y++){
            if($y%2==0){
                $arry[$x][$y] = 0;
            }else{
                $arry[$x][$y] = "a";
            }
        }
    }*/

    /*for($x=0;$x<=2;$x++){
        for($y=0;$y<=2;$y++){
            echo "<br>X = ".$x." Y = ".$y." Matriz = ".$arry[$x][$y]."<br>";
        }
    }*/
    
    
    /*for ($mes = 1; $mes <= 12; $mes++) {
        echo date("l", mktime(0, 0, 0, $mes, 1)) . "<br>";
    }*/
    

    
    for ($mes = 1; $mes <= 12; $mes++) {
        $data = mktime(0, 0, 0, $mes, 1, date("Y"));
        $nomeMes = date("F", $data);
        $diaSemana = date("l", $data);
        $ultimoDia = date("t", $data);
        echo $nomeMes ."1º cai em uma". $diaSemana ."e termina no dia". $ultimoDia ."<br>";
    }

?>