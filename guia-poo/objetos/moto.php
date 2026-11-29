<?php
require_once 'clases/Moto.php';
$moto = new Moto(2, 'Yamaha');
$moto->encenderMotor();
if ($moto->arrancar()) {
    echo 'La moto esta andando';
} else {
    echo 'No se puede arrancar la moto si el motor no esta encendido';
}
