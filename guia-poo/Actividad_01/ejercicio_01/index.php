<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Empleado</title>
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
            padding: 0.5rem;
            border-radius: 10px;
            box-shadow: 0 10px 25px #3b5557;
            max-width: 400px;
            width: 100%;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            justify-content: center;
            padding: 15px;
        }

        form h2 {
            font-size: 1.5rem;
            color: rgb(35, 47, 38);
            text-align: center;
        }

        .campo {
            display: flex;
            justify-content: space-between;
            gap: 6px;
            align-items: center;
        }

        input {
            width: 80%;
            padding: 0.5rem;
            border-radius: 10px;
            border: 1px solid #081c15;
            font-family: inherit;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 0 2px #9eb1b3;
        }

        label {
            font-size: 1rem;
            font-weight: 500;
            color: #081c15;
        }

        button {
            padding: 10px;
            border-radius: 8px;
            background-color: #9eb1b3;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s, color 0.2s;
        }

        button:hover {
            background-color: #1c3638;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container">
        <form action="procesardatos.php" method="POST">
            <h2>Datos del Empleado</h2>

            <div class="campo">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="campo">
                <label for="sueldo">Sueldo:</label>
                <input type="number" id="sueldo" name="sueldo" step="any" min="0" required>
            </div>

            <div class="campo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="campo">
                <label for="fechaNacimiento">F. Nacimiento:</label>
                <input type="date" id="fechaNacimiento" name="fechaNacimiento" required>
            </div>

            <div class="campo">
                <label for="peso">Peso (kg):</label>
                <input type="number" id="peso" name="peso" step="any" min="0" required>
            </div>

            <div class="campo">
                <label for="altura">Altura (m):</label>
                <input type="number" id="altura" name="altura" step="0.01" min="0" required>
            </div>

            <button type="submit">Enviar Datos</button>
        </form>
    </div>
</body>

</html>