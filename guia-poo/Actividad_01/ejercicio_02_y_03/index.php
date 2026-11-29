<?php
// INCLUIR LA CLASE ANTES DE INICIAR LA SESION
include "Cuenta.class.php";
session_start();

// INICIALIZAR EL VECTOR DE CUENTAS EN SESION SI NO EXISTE
if (!isset($_SESSION["cuentas"])) {
    $_SESSION["cuentas"] = array();
}

$mensaje = "";

// 1. CREAR UNA NUEVA CUENTA Y GUARDAR EL OBJETO EN EL VECTOR DE SESION
if (isset($_POST["crear_cuenta"])) {
    $numCuenta = trim($_POST["numeroCuenta"]);

    // VERIFICAR QUE EL NUMERO DE CUENTA NO EXISTA YA EN EL VECTOR
    if (isset($_SESSION["cuentas"][$numCuenta])) {
        $mensaje = "Error: Ya existe una cuenta registrada con el número " . $numCuenta . ".";
    } else {
        $nuevaCuenta = new Cuenta(
            $numCuenta,
            $_POST["nombreTitular"],
            floatval($_POST["saldo"]),
            $_POST["tipoCuenta"]
        );
        // GUARDAR EL OBJETO EN EL VECTOR DENTRO DE LA VARIABLE DE SESION
        $_SESSION["cuentas"][$numCuenta] = $nuevaCuenta;
        $mensaje = "Cuenta " . $numCuenta . " creada y guardada en sesión correctamente.";
    }
}

// REINICIAR TODAS LAS CUENTAS DE LA SESION
if (isset($_POST["limpiar_sesion"])) {
    $_SESSION["cuentas"] = array();
    $mensaje = "Se han eliminado todas las cuentas de la sesión.";
}

// 2. PROCESAR TRANSACCIONES SOBRE LAS CUENTAS GUARDADAS EN EL VECTOR
if (isset($_POST["accion"]) && isset($_POST["cuentaOrigen"])) {
    $accion = $_POST["accion"];
    $numOrigen = $_POST["cuentaOrigen"];
    $monto = isset($_POST["monto"]) ? floatval($_POST["monto"]) : 0;

    if (isset($_SESSION["cuentas"][$numOrigen])) {
        $cuentaOrigen = $_SESSION["cuentas"][$numOrigen];

        if ($accion == "ingresar") {
            $mensaje = $cuentaOrigen->ingresarDinero($monto);
        } elseif ($accion == "retirar") {
            $mensaje = $cuentaOrigen->retirarDinero($monto);
        } elseif ($accion == "factura") {
            $nombreFactura = isset($_POST["nombreFactura"]) ? $_POST["nombreFactura"] : "";
            $mensaje = $cuentaOrigen->pagarFactura($nombreFactura, $monto);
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
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Múltiples Cuentas - Sesiones PHP</title>
</head>

<body>
    <h1>Sistema Bancario con Vector en Sesión</h1>

    <!-- MOSTRAR MENSAJE DEL RESULTADO DE LA OPERACION -->
    <?php if ($mensaje != ""): ?>
        <p><strong>Resultado:</strong> <?php echo $mensaje; ?></p>
        <hr>
    <?php endif; ?>

    <!-- FORMULARIO PARA REGISTRAR CUENTAS EN EL VECTOR -->
    <h2>1. Registrar Nueva Cuenta</h2>
    <form method="POST" action="index.php">
        <label>Número de Cuenta:</label><br>
        <input type="text" name="numeroCuenta" required><br><br>

        <label>Nombre del Titular:</label><br>
        <input type="text" name="nombreTitular" required><br><br>

        <label>Saldo Inicial ($):</label><br>
        <input type="number" name="saldo" step="any" min="0" required><br><br>

        <label>Tipo de Cuenta:</label><br>
        <select name="tipoCuenta">
            <option value="Ahorros">Ahorros</option>
            <option value="Corriente">Corriente</option>
        </select><br><br>

        <button type="submit" name="crear_cuenta">Guardar Cuenta</button>
    </form>
    <hr>

    <!-- TABLA DE SALDOS REALES DE TODAS LAS CUENTAS EN SESION -->
    <h2>2. Cuentas Registradas en Sesión</h2>
    <?php if (empty($_SESSION["cuentas"])): ?>
        <p>No hay cuentas registradas todavía. Crea al menos una cuenta arriba.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Número de Cuenta</th>
                    <th>Titular</th>
                    <th>Tipo de Cuenta</th>
                    <th>Saldo Real Actual</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION["cuentas"] as $cuenta): ?>
                    <tr>
                        <td><?php echo $cuenta->getNumeroCuenta(); ?></td>
                        <td><?php echo $cuenta->getNombreTitular(); ?></td>
                        <td><?php echo $cuenta->getTipoCuenta(); ?></td>
                        <td><strong>$<?php echo number_format($cuenta->getSaldo(), 2); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <form method="POST" action="index.php">
            <button type="submit" name="limpiar_sesion">Eliminar todas las cuentas</button>
        </form>
        <hr>

        <!-- OPERACIONES DISPONIBLES -->
        <h2>3. Realizar Transacciones</h2>

        <!-- INGRESAR DINERO -->
        <h3>Ingresar Dinero</h3>
        <form method="POST" action="index.php">
            <input type="hidden" name="accion" value="ingresar">
            <label>Seleccione Cuenta:</label>
            <select name="cuentaOrigen" required>
                <?php foreach ($_SESSION["cuentas"] as $c): ?>
                    <option value="<?php echo $c->getNumeroCuenta(); ?>">
                        <?php echo $c->getNumeroCuenta() . " - " . $c->getNombreTitular(); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Monto ($):</label>
            <input type="number" name="monto" step="any" min="1" required>
            <button type="submit">Ingresar</button>
        </form>

        <!-- RETIRAR DINERO -->
        <h3>Retirar Dinero</h3>
        <form method="POST" action="index.php">
            <input type="hidden" name="accion" value="retirar">
            <label>Seleccione Cuenta:</label>
            <select name="cuentaOrigen" required>
                <?php foreach ($_SESSION["cuentas"] as $c): ?>
                    <option value="<?php echo $c->getNumeroCuenta(); ?>">
                        <?php echo $c->getNumeroCuenta() . " - " . $c->getNombreTitular(); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Monto ($):</label>
            <input type="number" name="monto" step="any" min="1" required>
            <button type="submit">Retirar</button>
        </form>

        <!-- PAGAR FACTURA -->
        <h3>Pagar Factura</h3>
        <form method="POST" action="index.php">
            <input type="hidden" name="accion" value="factura">
            <label>Seleccione Cuenta:</label>
            <select name="cuentaOrigen" required>
                <?php foreach ($_SESSION["cuentas"] as $c): ?>
                    <option value="<?php echo $c->getNumeroCuenta(); ?>">
                        <?php echo $c->getNumeroCuenta() . " - " . $c->getNombreTitular(); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Factura:</label>
            <input type="text" name="nombreFactura" placeholder="Ej. Luz, Internet" required>
            <label>Monto ($):</label>
            <input type="number" name="monto" step="any" min="1" required>
            <button type="submit">Pagar Factura</button>
        </form>

        <!-- TRANSFERIR SALDO ENTRE CUENTAS DEL VECTOR -->
        <h3>Transferir Saldo entre Cuentas</h3>
        <?php if (count($_SESSION["cuentas"]) < 2): ?>
            <p><em>Registra al menos dos cuentas para poder realizar transferencias entre usuarios.</em></p>
        <?php else: ?>
            <form method="POST" action="index.php">
                <input type="hidden" name="accion" value="transferir">
                <label>Cuenta Origen:</label>
                <select name="cuentaOrigen" required>
                    <?php foreach ($_SESSION["cuentas"] as $c): ?>
                        <option value="<?php echo $c->getNumeroCuenta(); ?>">
                            <?php echo $c->getNumeroCuenta() . " - " . $c->getNombreTitular(); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Cuenta Destino:</label>
                <select name="cuentaDestino" required>
                    <?php foreach ($_SESSION["cuentas"] as $c): ?>
                        <option value="<?php echo $c->getNumeroCuenta(); ?>">
                            <?php echo $c->getNumeroCuenta() . " - " . $c->getNombreTitular(); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Monto ($):</label>
                <input type="number" name="monto" step="any" min="1" required>
                <button type="submit">Transferir</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>