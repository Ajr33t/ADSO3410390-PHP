<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciclos en PHP</title>
</head>

<body>
    <?php
    $limite = 50;
    //CICLO FOR
    for ($i = 0; $i < $limite; $i++) {
        # IMPRESION DE LOS NÚMEROS DEL 0 AL 50
        echo "Numero: $i<br>";
    }

    //CICLO WHILE

    $limite = rand(50, 100);
    $inicio = 1;
    echo "<hr>";
    #IMPRESION DE NÚMEROS DEL 1 AL LIMITE ALEATORIO (ENTRE 50 Y 100)
    while ($inicio <= $limite) {
        echo "[WHILE] Número: " . $inicio . "<br>";
        $inicio++;
    }

    //CICLO DO WHILE

    $dia = date("d");
    # MOSTRAR LOS NUMEROS DE UN NÚMERO RANDOM (ENTRE 10 Y 20) A LA FECHA ACTUAL
    do {
        echo "[DO..WHILE] Número $inicio";
        $inicio++;
    } while ($inicio <= $dia);

    echo "<hr>";
    #MOSTRAR LA TABLA DE MULTIPLICAR DEL 2.
    #UTILIZAR FOR, WHILE Y DO WHILE

    //FOR
    echo "TABLA DE MULTIPLICAR DEL 2 /CICLO FOR";
    echo "<br>";
    $inicio = 1;
    for ($i = 0; $i < 10; $i++) {
        $numero = $inicio * 2;
        echo "2x{$inicio}= {$numero}";
        $inicio = $inicio + 1;
        echo "<br>";
    }

    //WHILE
    echo "<hr>";
    echo "TABLA DE MULTIPLICAR DEL 2 /CICLO WHILE";
    echo "<br>";
    $inicio2 = 1;
    while ($inicio2 <= 10) {
        $numero = $inicio2 * 2;
        echo "2x{$inicio2}= {$numero}";
        $inicio2 = $inicio2 + 1;
        echo "<br>";
    }

    //DO WHILE
    echo "<hr>";
    echo "TABLA DE MULTIPLICAR DEL 2 /CICLO DO WHILE";
    echo "<br>";
    $inicio3 = 1;
    do {
        $numero = $inicio3 * 2;
        echo "2x{$inicio3}= {$numero}";
        $inicio3 = $inicio3 + 1;
        echo "<br>";
    } while ($inicio3 <= 10);




    ?>
</body>

</html>