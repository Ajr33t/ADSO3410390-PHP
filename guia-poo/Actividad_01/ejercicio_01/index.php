<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Empleado</title>
</head>

<body>
    <h2>Datos del Empleado</h2>

    <!-- FORMULARIO QUE ENVIA LOS DATOS POR POST A PROCESARDATOS.PHP -->
    <form action="procesardatos.php" method="POST">
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="sueldo">Sueldo:</label><br>
        <input type="number" id="sueldo" name="sueldo" step="any" required><br><br>

        <label for="email">Correo Electrónico:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="fechaNacimiento">Fecha de Nacimiento:</label><br>
        <input type="date" id="fechaNacimiento" name="fechaNacimiento" required><br><br>

        <label for="peso">Peso (kg):</label><br>
        <input type="number" id="peso" name="peso" step="any" required><br><br>

        <label for="altura">Altura (m):</label><br>
        <input type="number" id="altura" name="altura" step="0.01" required><br><br>

        <button type="submit">Enviar Datos</button>
    </form>
</body>

</html>