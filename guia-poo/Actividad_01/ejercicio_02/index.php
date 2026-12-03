<?php
// EJERCICIO 02 - CLASE CUENTA (SIN SESIONES)
// COMO NO HAY SESION, LOS DATOS DE LA CUENTA SE ENVIAN EN EL FORMULARIO CADA VEZ
require_once "Cuenta.class.php";

$mensaje = "";

// VALORES INICIALES DEL FORMULARIO
$numeroCuenta = "";
$nombreTitular = "";
$saldo = "";
$tipoCuenta = "Ahorros";
$accion = "ingresar";
$nombreFactura = "";
$numeroDestino = "";
$nombreDestino = "";
$saldoDestino = "";
$tipoDestino = "Ahorros";

if (isset($_POST["ejecutar"])) {
    // RECIBIR LOS DATOS DE LA CUENTA ORIGEN
    $numeroCuenta = trim($_POST["numeroCuenta"]);
    $nombreTitular = trim($_POST["nombreTitular"]);
    $saldo = floatval($_POST["saldo"]);
    $tipoCuenta = $_POST["tipoCuenta"];

    // RECIBIR LA OPERACION Y SUS DATOS
    $accion = $_POST["accion"];
    $monto = floatval($_POST["monto"]);
    $nombreFactura = trim($_POST["nombreFactura"]);

    // RECIBIR LOS DATOS DE LA CUENTA DESTINO (SOLO SE USAN AL TRANSFERIR)
    $numeroDestino = trim($_POST["numeroDestino"]);
    $nombreDestino = trim($_POST["nombreDestino"]);
    $saldoDestino = $_POST["saldoDestino"];
    $tipoDestino = $_POST["tipoDestino"];

    if ($numeroCuenta == "" || $nombreTitular == "") {
        $mensaje = "Error: Debes escribir el número de cuenta y el titular.";
    } elseif ($saldo < 0) {
        $mensaje = "Error: El saldo no puede ser negativo.";
    } else {
        // CREAR EL OBJETO CUENTA CON LOS DATOS RECIBIDOS
        $cuenta = new Cuenta($numeroCuenta, $nombreTitular, $saldo, $tipoCuenta);

        if ($accion == "ingresar") {
            $mensaje = $cuenta->ingresarDinero($monto);
        } elseif ($accion == "retirar") {
            $mensaje = $cuenta->retirarDinero($monto);
        } elseif ($accion == "factura") {
            if ($nombreFactura == "") {
                $mensaje = "Error: Debes escribir el nombre de la factura.";
            } else {
                $mensaje = $cuenta->pagarFactura($nombreFactura, $monto);
            }
        } elseif ($accion == "transferir") {
            if ($numeroDestino == "" || $nombreDestino == "") {
                $mensaje = "Error: Debes escribir el número y el titular de la cuenta destino.";
            } else {
                $cuentaDestino = new Cuenta($numeroDestino, $nombreDestino, floatval($saldoDestino), $tipoDestino);
                $mensaje = $cuenta->transferirSaldo($cuentaDestino, $monto);
                // EL SALDO NUEVO DE LA CUENTA DESTINO TAMBIEN SE DEVUELVE AL FORMULARIO
                $saldoDestino = $cuentaDestino->getSaldo();
            }
        }

        // SE DEVUELVE EL SALDO ACTUALIZADO AL FORMULARIO PARA PODER SEGUIR OPERANDO
        $saldo = $cuenta->getSaldo();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 02 - Cuenta</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="pagina">

        <!-- RESULTADO DE LA OPERACION -->
        <?php if ($mensaje != ""): ?>
            <div class="container mensaje">
                <p><strong>Resultado:</strong> <?php echo htmlspecialchars($mensaje); ?></p>
            </div>
        <?php endif; ?>

        <div class="container">
            <form method="POST" action="index.php">
                <h2>Ejercicio 02 - Cuenta</h2>

                <!-- DATOS DE LA CUENTA ORIGEN -->
                <h3>Datos de la cuenta</h3>
                <div class="campo">
                    <label>N° cuenta:</label>
                    <input type="text" name="numeroCuenta" value="<?php echo htmlspecialchars($numeroCuenta); ?>" required>
                </div>
                <div class="campo">
                    <label>Titular:</label>
                    <input type="text" name="nombreTitular" value="<?php echo htmlspecialchars($nombreTitular); ?>" required>
                </div>
                <div class="campo">
                    <label>Saldo ($):</label>
                    <input type="number" name="saldo" step="any" min="0" value="<?php echo $saldo; ?>" required>
                </div>
                <div class="campo">
                    <label>Tipo:</label>
                    <select name="tipoCuenta">
                        <option value="Ahorros" <?php if ($tipoCuenta == "Ahorros") echo "selected"; ?>>Ahorros</option>
                        <option value="Corriente" <?php if ($tipoCuenta == "Corriente") echo "selected"; ?>>Corriente</option>
                    </select>
                </div>

                <!-- OPERACION A REALIZAR -->
                <h3>Operación</h3>
                <div class="campo">
                    <label>Acción:</label>
                    <select name="accion">
                        <option value="ingresar" <?php if ($accion == "ingresar") echo "selected"; ?>>Ingresar dinero</option>
                        <option value="retirar" <?php if ($accion == "retirar") echo "selected"; ?>>Retirar dinero</option>
                        <option value="factura" <?php if ($accion == "factura") echo "selected"; ?>>Pagar factura</option>
                        <option value="transferir" <?php if ($accion == "transferir") echo "selected"; ?>>Transferir saldo</option>
                    </select>
                </div>
                <div class="campo">
                    <label>Monto ($):</label>
                    <input type="number" name="monto" step="any" min="0.01" required>
                </div>
                <div class="campo">
                    <label>Factura:</label>
                    <input type="text" name="nombreFactura" placeholder="Solo al pagar factura" value="<?php echo htmlspecialchars($nombreFactura); ?>">
                </div>

                <!-- DATOS DE LA CUENTA DESTINO -->
                <h3>Cuenta destino (solo al transferir)</h3>
                <div class="campo">
                    <label>N° cuenta:</label>
                    <input type="text" name="numeroDestino" value="<?php echo htmlspecialchars($numeroDestino); ?>">
                </div>
                <div class="campo">
                    <label>Titular:</label>
                    <input type="text" name="nombreDestino" value="<?php echo htmlspecialchars($nombreDestino); ?>">
                </div>
                <div class="campo">
                    <label>Saldo ($):</label>
                    <input type="number" name="saldoDestino" step="any" min="0" value="<?php echo htmlspecialchars($saldoDestino); ?>">
                </div>
                <div class="campo">
                    <label>Tipo:</label>
                    <select name="tipoDestino">
                        <option value="Ahorros" <?php if ($tipoDestino == "Ahorros") echo "selected"; ?>>Ahorros</option>
                        <option value="Corriente" <?php if ($tipoDestino == "Corriente") echo "selected"; ?>>Corriente</option>
                    </select>
                </div>

                <button type="submit" name="ejecutar">Ejecutar operación</button>
            </form>
        </div>

    </div>
</body>

</html>
