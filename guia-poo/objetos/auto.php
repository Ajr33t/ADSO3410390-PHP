<?php
require_once '../clases/auto.php';
$auto = new Auto(4, 4, 'Ford');
$auto->encenderMotor();
if ($auto->arrancar()) {
    echo 'El auto esta andando';
} else {
    echo 'No se puede arrancar el auto si el motor no esta encendido';
}
