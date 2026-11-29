<?php
// INCLUIR EL ARCHIVO DE LA CLASE EMPLEADO
include "Empleado.class.php";

// VERIFICAR QUE LOS DATOS LLEGUEN POR EL METODO POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // RECIBIR LOS DATOS DEL FORMULARIO
    $nombre = $_POST["nombre"];
    $sueldo = $_POST["sueldo"];
    $email = $_POST["email"];
    $fechaNacimiento = $_POST["fechaNacimiento"];
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];

    // CREAR UN OBJETO DE LA CLASE EMPLEADO
    $empleado = new Empleado();

    // LLAMAR AL METODO INICIALIZAR CON LOS DATOS RECIBIDOS
    $empleado->inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura);

    // MOSTRAR LOS RESULTADOS DE LOS METODOS
    echo "<h2>Resultados del Empleado</h2>";
    $empleado->imprimirImpuestos();
    $empleado->verificarVotacion();

    echo "<br><a href=\"index.php\">Volver al formulario</a>";
} else {
    echo "No se han recibido datos del formulario.";
}
