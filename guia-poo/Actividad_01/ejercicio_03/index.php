<?php
// EJERCICIO 03 - CLASE CUENTA CON OBJETOS GUARDADOS EN SESION
// LA CLASE SE INCLUYE ANTES DE session_start() PARA QUE PHP PUEDA RECONSTRUIR LOS OBJETOS GUARDADOS
require_once "Cuenta.class.php";
session_start();

// VECTOR DE CUENTAS DENTRO DE LA VARIABLE DE SESION
if (!isset($_SESSION["cuentas"])) {
    $_SESSION["cuentas"] = array();
}

$mensaje = "";

// 1. CREAR UNA CUENTA Y GUARDAR EL OBJETO EN EL VECTOR DE SESION
if (isset($_POST["crear_cuenta"])) {
    $numCuenta = trim($_POST["numeroCuenta"]);
    $titular = trim($_POST["nombreTitular"]);
    $saldoInicial = floatval($_POST["saldo"]);

    if ($numCuenta == "" || $titular == "") {
        $mensaje = "Error: Debes escribir el número de cuenta y el titular.";
    } elseif ($saldoInicial < 0) {
        $mensaje = "Error: El saldo inicial no puede ser negativo.";
    } elseif (isset($_SESSION["cuentas"][$numCuenta])) {
        // EL NUMERO DE CUENTA ES LA POSICION DEL VECTOR, ASI QUE NO SE PUEDE REPETIR
        $mensaje = "Error: Ya existe una cuenta registrada con el número " . $numCuenta . ".";
    } else {
        $nuevaCuenta = new Cuenta($numCuenta, $titular, $saldoInicial, $_POST["tipoCuenta"]);
        $_SESSION["cuentas"][$numCuenta] = $nuevaCuenta;
        $mensaje = "Cuenta " . $numCuenta . " creada y guardada en sesión correctamente.";
    }
}

// BORRAR TODAS LAS CUENTAS DE LA SESION
if (isset($_POST["limpiar_sesion"])) {
    $_SESSION["cuentas"] = array();
    $mensaje = "Se han eliminado todas las cuentas de la sesión.";
}

// 2. TRANSACCIONES SOBRE LAS CUENTAS GUARDADAS EN EL VECTOR
if (isset($_POST["accion"]) && isset($_POST["cuentaOrigen"])) {
    $accion = $_POST["accion"];
    $numOrigen = $_POST["cuentaOrigen"];
    $monto = isset($_POST["monto"]) ? floatval($_POST["monto"]) : 0;

    if (isset($_SESSION["cuentas"][$numOrigen])) {
        // COMO ES UN OBJETO, LOS CAMBIOS QUEDAN GUARDADOS EN LA SESION
        $cuentaOrigen = $_SESSION["cuentas"][$numOrigen];

        if ($accion == "ingresar") {
            $mensaje = $cuentaOrigen->ingresarDinero($monto);
        } elseif ($accion == "retirar") {
            $mensaje = $cuentaOrigen->retirarDinero($monto);
        } elseif ($accion == "factura") {
            $nombreFactura = isset($_POST["nombreFactura"]) ? trim($_POST["nombreFactura"]) : "";
            if ($nombreFactura == "") {
                $mensaje = "Error: Debes escribir el nombre de la factura.";
            } else {
                $mensaje = $cuentaOrigen->pagarFactura($nombreFactura, $monto);
            }
        } elseif ($accion == "transferir") {
            $numDestino = isset($_POST["cuentaDestino"]) ? $_POST["cuentaDestino"] : "";
            if (isset($_SESSION["cuentas"][$numDestino])) {
                $cuentaDestino = $_SESSION["cuentas"][$numDestino];
                $mensaje = $cuentaOrigen->transferirSaldo($cuentaDestino, $monto);
            } else {
                $mensaje = "Error: La cuenta destino seleccionada no existe.";
            }
        }
    } else {
        $mensaje = "Error: La cuenta seleccionada no existe.";
    }
}

// OPCIONES DE LOS SELECT (SE ARMAN UNA SOLA VEZ Y SE USAN EN TODOS LOS FORMULARIOS)
$opciones = "";
foreach ($_SESSION["cuentas"] as $c) {
    $opciones .= '<option value="' . htmlspecialchars($c->getNumeroCuenta()) . '">'
        . htmlspecialchars($c->getNumeroCuenta() . " - " . $c->getNombreTitular())
        . '</option>';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 03 - Cuentas en sesión</title>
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

        <!-- FORMULARIO PARA CREAR CUENTAS EN EL VECTOR -->
        <div class="container">
            <form method="POST" action="index.php">
                <h2>Registrar cuenta</h2>
                <div class="campo">
                    <label>N° cuenta:</label>
                    <input type="text" name="numeroCuenta" required>
                </div>
                <div class="campo">
                    <label>Titular:</label>
                    <input type="text" name="nombreTitular" required>
                </div>
                <div class="campo">
                    <label>Saldo ($):</label>
                    <input type="number" name="saldo" step="any" min="0" required>
                </div>
                <div class="campo">
                    <label>Tipo:</label>
                    <select name="tipoCuenta">
                        <option value="Ahorros">Ahorros</option>
                        <option value="Corriente">Corriente</option>
                    </select>
                </div>
                <button type="submit" name="crear_cuenta">Guardar cuenta</button>
            </form>
        </div>

        <!-- TABLA CON EL SALDO REAL DE CADA CUENTA GUARDADA EN SESION -->
        <div class="container">
            <form method="POST" action="index.php">
                <h2>Cuentas en sesión</h2>
                <?php if (empty($_SESSION["cuentas"])): ?>
                    <p>No hay cuentas registradas todavía. Crea al menos una.</p>
                <?php else: ?>
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>N° cuenta</th>
                                <th>Titular</th>
                                <th>Tipo</th>
                                <th>Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION["cuentas"] as $cuenta): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cuenta->getNumeroCuenta()); ?></td>
                                    <td><?php echo htmlspecialchars($cuenta->getNombreTitular()); ?></td>
                                    <td><?php echo htmlspecialchars($cuenta->getTipoCuenta()); ?></td>
                                    <td><strong>$<?php echo number_format($cuenta->getSaldo(), 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="submit" name="limpiar_sesion">Eliminar todas las cuentas</button>
                <?php endif; ?>
            </form>
        </div>

        <!-- TRANSACCIONES (SOLO SI HAY CUENTAS) -->
        <?php if (!empty($_SESSION["cuentas"])): ?>

            <!-- INGRESAR DINERO -->
            <div class="container">
                <form method="POST" action="index.php">
                    <h2>Ingresar dinero</h2>
                    <input type="hidden" name="accion" value="ingresar">
                    <div class="campo">
                        <label>Cuenta:</label>
                        <select name="cuentaOrigen" required><?php echo $opciones; ?></select>
                    </div>
                    <div class="campo">
                        <label>Monto ($):</label>
                        <input type="number" name="monto" step="any" min="0.01" required>
                    </div>
                    <button type="submit">Ingresar</button>
                </form>
            </div>

            <!-- RETIRAR DINERO -->
            <div class="container">
                <form method="POST" action="index.php">
                    <h2>Retirar dinero</h2>
                    <input type="hidden" name="accion" value="retirar">
                    <div class="campo">
                        <label>Cuenta:</label>
                        <select name="cuentaOrigen" required><?php echo $opciones; ?></select>
                    </div>
                    <div class="campo">
                        <label>Monto ($):</label>
                        <input type="number" name="monto" step="any" min="0.01" required>
                    </div>
                    <button type="submit">Retirar</button>
                </form>
            </div>

            <!-- PAGAR FACTURA -->
            <div class="container">
                <form method="POST" action="index.php">
                    <h2>Pagar factura</h2>
                    <input type="hidden" name="accion" value="factura">
                    <div class="campo">
                        <label>Cuenta:</label>
                        <select name="cuentaOrigen" required><?php echo $opciones; ?></select>
                    </div>
                    <div class="campo">
                        <label>Factura:</label>
                        <input type="text" name="nombreFactura" placeholder="Ej. Luz, Internet" required>
                    </div>
                    <div class="campo">
                        <label>Monto ($):</label>
                        <input type="number" name="monto" step="any" min="0.01" required>
                    </div>
                    <button type="submit">Pagar factura</button>
                </form>
            </div>

            <!-- TRANSFERIR SALDO ENTRE CUENTAS DEL VECTOR -->
            <div class="container">
                <form method="POST" action="index.php">
                    <h2>Transferir saldo</h2>
                    <?php if (count($_SESSION["cuentas"]) < 2): ?>
                        <p>Registra al menos dos cuentas para poder transferir.</p>
                    <?php else: ?>
                        <input type="hidden" name="accion" value="transferir">
                        <div class="campo">
                            <label>Origen:</label>
                            <select name="cuentaOrigen" required><?php echo $opciones; ?></select>
                        </div>
                        <div class="campo">
                            <label>Destino:</label>
                            <select name="cuentaDestino" required><?php echo $opciones; ?></select>
                        </div>
                        <div class="campo">
                            <label>Monto ($):</label>
                            <input type="number" name="monto" step="any" min="0.01" required>
                        </div>
                        <button type="submit">Transferir</button>
                    <?php endif; ?>
                </form>
            </div>

        <?php endif; ?>

    </div>
</body>

</html>