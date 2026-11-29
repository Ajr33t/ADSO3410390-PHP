<?php

class Empleado
{
    // ATRIBUTOS DE LA CLASE
    private $nombre;
    private $sueldo;
    private $email;
    private $fechaNacimiento;
    private $peso;
    private $altura;

    // METODO PARA INICIALIZAR TODOS LOS ATRIBUTOS
    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura)
    {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    // METODO PRIVADO QUE EVALUA SI EL SUELDO SUPERA LOS $2.000.000
    private function debePagarImpuestos($sueldo)
    {
        if ($sueldo > 2000000) {
            return true;
        } else {
            return false;
        }
    }

    // SEGUNDO METODO: IMPRIME EL NOMBRE Y SI DEBE O NO PAGAR IMPUESTOS
    public function imprimirImpuestos()
    {
        echo "Empleado: " . $this->nombre . "<br>";

        if ($this->debePagarImpuestos($this->sueldo)) {
            echo "Debe pagar impuestos.<br>";
        } else {
            echo "No debe pagar impuestos.<br>";
        }
    }

    // METODO PARA CALCULAR LA EDAD Y VERIFICAR SI PUEDE VOTAR
    public function verificarVotacion()
    {
        $fechaNac = new DateTime($this->fechaNacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($fechaNac)->y;

        echo "Edad de " . $this->nombre . ": " . $edad . " años.<br>";

        if ($edad >= 18) {
            echo "Puede votar.<br>";
        } else {
            echo "No puede votar.<br>";
        }
    }
}
