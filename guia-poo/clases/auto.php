<?php
// class Auto
// {
//     private $motor_encendido = false;
//     private $cantidad_de_puertas;
//     private $cantidad_de_ruedas;
//     private $marca;
//     public function __construct(
//         $cantidad_de_puertas,
//         $cantidad_de_ruedas,
//         $marca
//     ) {

//         $this->cantidad_de_puertas = $cantidad_de_puertas;
//         $this->cantidad_de_ruedas = $cantidad_de_ruedas;
//         $this->marca = $marca;
//     }


//     public function encenderMotor()
//     {
//         $this->motor_encendido = true;
//     }
//     public function apagarMotor()
//     {
//         $this->motor_encendido = false;
//     }
//     //Verifica si el motor está encendido para saber si el auto puede arrancar o no.
//     public function arrancar()
//     {
//         return $this->motor_encendido;
//     }
// }


//Ante de definir la clase incluimos la clase padre Vehiculo.
require_once 'Vehiculo.php';
class Auto extends Vehiculo
{
    public function __construct(
        $cantidad_de_puertas,
        $cantidad_de_ruedas,
        $marca
    ) {
        parent::__construct(
            $cantidad_de_puertas,
            $cantidad_de_ruedas,
            $marca
        );
    }
}
