<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condicionales</title>
</head>

<body>
    <?php
    $dia = date("d");
    echo "Dia: " . $dia;

    $diaLetras = date("D");
    echo "<br> Día en letras: " . $diaLetras; //COCATENACION CON PUNTO

    $diaSemana = date("N");
    echo "<br>Día semana: $diaSemana"; //COCATENACION CON COMILLAS
    echo '<br>Día semana: $diaSemana'; //NO SE COCATENA LA VARIABLE

    //___________________________________________________________________________________

    //MOSTRAR MIERCOLES
    $diasVector = ["Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo"];
    echo "<br><hr>Día Semana " . $diasVector[$diaSemana - 1];
    echo "<br>Día Semana {$diasVector[$diaSemana - 1]}"; //INTERPOLACION

    //___________________________________________________________________________________

    //MOSTRAR MES
    $mesesVector = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    $mesNumero = date("n");
    echo "<br><hr>Mes: {$mesesVector[$mesNumero - 1]}";
    //___________________________________________________________________________________

    //CONDICIONALES EN PHP

    if ($diaSemana <= 15 && $mesesVector <= 11) {
        echo "<br><hr>Ahorrando para Black Friday";
    } else {
        echo "<br><hr>Gastandome el dinero en Black Friday";
    }

    //___________________________________________________________________________________

    $numAleatorio = rand(1, 3000);
    echo "<hr>Número Aleatorio: $numAleatorio <br>";
    if ($numAleatorio < 1000) {
        echo "El numero es menor a 1000";
    } elseif ($numAleatorio <= 1500) {
        echo "EL número esta entre 1000 y 1500";
    } elseif ($numAleatorio <= 2000) {
        echo "EL número esta entre 1501 y 2000";
    } else {
        echo "El número es mayor as 2000 ";
    }
    ?>
</body>

</html>