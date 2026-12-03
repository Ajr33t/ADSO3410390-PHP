<?php

$nombre = $_POST["txtNombre"] ?? "";
$estudio = $_POST["txtTipoEstudio"] ?? "";

$deportes = [];
if (!empty($_POST["txtBaloncesto"])) {
    $deportes[] = "Baloncesto";
}
if (!empty($_POST["txtFutbol"])) {
    $deportes[] = "Futbol";
}
if (!empty($_POST["txtTenis"])) {
    $deportes[] = "Tenis";
}
if (!empty($_POST["txtVoleibol"])) {
    $deportes[] = "Voleibol";
}

$msgdeportes = implode(", ", $deportes);
$Observaciones = $_POST["txtObservaciones"] ?? "";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <main class="container">
        <div class="campo2">
            <label>Nombre: <?php echo $nombre ?></label>
        </div>
        <div class="campo2">
            <label>Tipo de Estudio: <?php echo $estudio ?></label>
        </div>
        <div class="campo2">
            <label>Deporte: <?php echo $msgdeportes ?></label>
        </div>
        <div class="campo2">
            <label>Observaciones: <?php echo $Observaciones ?></label>
        </div>