<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    //TIPOS DE VARIABLES
    //EN PHP NO ES NECESARIO DECLARAR EL TIPO DE DATOS
    $dia = 4; //TIPO INT
    $salario = 20000.50; //TIPO DOUBLE
    $nombre = "Ana"; //TIPO STRING
    $estado = true; //TIPO BOOLEANO

    //IMPRESION DE VARIABLES
    echo "<br>Variable tipo entero: $dia";
    echo "<br>Variable tipo double: " . $salario;
    echo "<br>Variable tipo String: " . $nombre;
    echo "<br>Variable tipo Booleano: " . $estado;
    echo "<hr>";

    echo "{$nombre} gana: \$$salario"; //INTERPOLACIÓN Y ESCAPE DE CARACTERES
    echo "<br>";
    $texto = sprintf("Hoy es %d", $dia);
    echo $texto;
    $peras = 3;
    $manzanas = 5;
    $mangos = 4;
    $precioFrutas = 25500.30;
    $texto = sprintf("Soy %s y tengo %d peras, %d manzanas, %d mango y costaron $%.2f", $nombre, $peras, $manzanas, $mangos, $precioFrutas);
    echo "<br>" . $texto;

    //USO DE HEREDOC
    echo "<hr>";
    $titulo = "Programa de Formación";
    $texto = "Análisis y Desarrollo de Software";
    $html = <<<HTML
    <div class="card">
        <h2>$titulo</h2>
        <p> $texto </p>
    </div>
    HTML;
    echo $html;

    echo "<hr>";
    $numAleatorio = rand(10, 15);
    $numeroVector = ["Diez", "Once", "Doce", "Trece", "Catorce", "Quince"];
    echo "Numero Aleatorio: $numAleatorio ";
    echo "<br>Numero Aleatorio: " . $numeroVector[$numAleatorio - 10];
    ?>
</body>

</html>