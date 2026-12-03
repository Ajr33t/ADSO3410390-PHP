<?php
// INCLUIR EL ARCHIVO DE LA CLASE EMPLEADO
include "Empleado.class.php";

// VERIFICAR QUE LOS DATOS LLEGUEN POR EL MÉTODO POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // RECIBIR Y SANITIZAR LOS DATOS DEL FORMULARIO
    $nombre          = trim($_POST["nombre"] ?? "");
    $sueldo          = floatval($_POST["sueldo"] ?? 0);
    $email           = trim($_POST["email"] ?? "");
    $fechaNacimiento = $_POST["fechaNacimiento"] ?? "";
    $peso            = floatval($_POST["peso"] ?? 0);
    $altura          = floatval($_POST["altura"] ?? 0);

    // VALIDACIÓN BÁSICA
    if ($nombre === "" || $email === "" || $fechaNacimiento === "") {
        echo "Faltan datos obligatorios. <a href='index.php'>Volver</a>";
        exit;
    }

    // CREAR EL OBJETO DE LA CLASE EMPLEADO (el constructor inicializa todo)
    $empleado = new Empleado($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura);
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resultados del Empleado</title>
        <style>
            /* Reset básico */
            @import url("https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap");
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                min-height: 100vh;
                font-family: "Roboto", sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                background-color: #081c15;
                padding: 20px;
            }

            .container {
                background-color: #4f6e71;
                padding: 1rem;
                border-radius: 10px;
                box-shadow: 0 10px 25px #3b5557;
                max-width: 420px;
                width: 100%;
            }

            .container h2 {
                font-size: 1.5rem;
                color: rgb(35, 47, 38);
                text-align: center;
                margin-bottom: 12px;
            }

            .seccion {
                margin-bottom: 14px;
            }

            .seccion h3 {
                font-size: 1.05rem;
                color: #081c15;
                margin-bottom: 8px;
                border-left: 4px solid #081c15;
                padding-left: 8px;
            }

            .dato {
                background: #9eb1b3;
                padding: 8px 12px;
                border-radius: 8px;
                margin: 6px 0;
                color: #081c15;
                font-size: 0.92rem;
            }

            .resultado {
                padding: 10px 12px;
                border-radius: 8px;
                font-weight: 600;
                margin: 8px 0;
                font-size: 0.92rem;
            }

            .resultado.si {
                background: #b7e4c7;
                color: #1b4332;
                border-left: 5px solid #1b4332;
            }

            .resultado.no {
                background: #ffb4a2;
                color: #6a040f;
                border-left: 5px solid #6a040f;
            }

            .volver {
                display: block;
                text-align: center;
                margin-top: 18px;
                padding: 10px;
                background-color: #9eb1b3;
                color: #081c15;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 500;
                transition: background-color 0.2s, color 0.2s;
            }

            .volver:hover {
                background-color: #1c3638;
                color: #fff;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h2>Resultados del Empleado</h2>

            <div class="seccion">
                <h3>Datos registrados</h3>
                <?php $empleado->mostrarDatos(); ?>
            </div>

            <div class="seccion">
                <h3>Impuestos</h3>
                <?php $empleado->imprimirImpuestos(); ?>
            </div>

            <div class="seccion">
                <h3>Votación</h3>
                <?php $empleado->verificarVotacion(); ?>
            </div>

            <a class="volver" href="index.php">← Volver al formulario</a>
        </div>
    </body>

    </html>
    <?php
    // DESTRUIR EL OBJETO (dispara __destruct)
    unset($empleado);
} else {
    echo "No se han recibido datos del formulario. <a href='index.php'>Volver</a>";
}