<?php

class Empleado
{
    // ATRIBUTOS DE LA CLASE (encapsulados con private)
    private $nombre;
    private $sueldo;
    private $email;
    private $fechaNacimiento;
    private $peso;
    private $altura;

    // CONSTRUCTOR: se dispara automáticamente al crear el objeto
    public function __construct($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura)
    {
        $this->inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura);
    }

    // MÉTODO PARA INICIALIZAR TODOS LOS ATRIBUTOS
    public function inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura)
    {
        $this->nombre          = $nombre;
        $this->sueldo          = (float) $sueldo;
        $this->email           = $email;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->peso            = (float) $peso;
        $this->altura          = (float) $altura;
    }

    // DESTRUCTOR
    public function __destruct()
    {
        // Se puede usar para liberar recursos.
    }

    // ==================== GETTERS ====================
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getSueldo()
    {
        return $this->sueldo;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }
    public function getPeso()
    {
        return $this->peso;
    }
    public function getAltura()
    {
        return $this->altura;
    }

    // ==================== SETTERS ====================
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function setSueldo($sueldo)
    {
        $this->sueldo = (float) $sueldo;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function setFechaNacimiento($fecha)
    {
        $this->fechaNacimiento = $fecha;
    }
    public function setPeso($peso)
    {
        $this->peso = (float) $peso;
    }
    public function setAltura($altura)
    {
        $this->altura = (float) $altura;
    }

    // MÉTODO PRIVADO QUE EVALÚA SI EL SUELDO SUPERA LOS $2.000.000
    private function debePagarImpuestos($sueldo)
    {
        return $sueldo > 2000000;
    }

    // MÉTODO QUE IMPRIME EL NOMBRE Y SI DEBE O NO PAGAR IMPUESTOS
    public function imprimirImpuestos()
    {
        echo "<p class='dato'><strong>Empleado:</strong> " . htmlspecialchars($this->nombre) . "</p>";

        if ($this->debePagarImpuestos($this->sueldo)) {
            echo "<p class='resultado si'>✔ Debe pagar impuestos.</p>";
        } else {
            echo "<p class='resultado no'>✘ No debe pagar impuestos.</p>";
        }
    }

    // MÉTODO PARA CALCULAR LA EDAD Y VERIFICAR SI PUEDE VOTAR
    public function verificarVotacion()
    {
        $fechaNac = new DateTime($this->fechaNacimiento);
        $hoy      = new DateTime();
        $edad     = $hoy->diff($fechaNac)->y;

        echo "<p class='dato'><strong>Edad de " . htmlspecialchars($this->nombre) . ":</strong> " . $edad . " años.</p>";

        if ($edad >= 18) {
            echo "<p class='resultado si'>✔ Puede votar.</p>";
        } else {
            echo "<p class='resultado no'>✘ No puede votar.</p>";
        }
    }

    // MÉTODO EXTRA: MUESTRA TODOS LOS DATOS DEL EMPLEADO
    public function mostrarDatos()
    {
        echo "<p class='dato'><strong>Nombre:</strong> "           . htmlspecialchars($this->nombre) . "</p>";
        echo "<p class='dato'><strong>Sueldo:</strong> $"          . number_format($this->sueldo, 0, ',', '.') . "</p>";
        echo "<p class='dato'><strong>Email:</strong> "            . htmlspecialchars($this->email) . "</p>";
        echo "<p class='dato'><strong>Fecha nacimiento:</strong> " . htmlspecialchars($this->fechaNacimiento) . "</p>";
        echo "<p class='dato'><strong>Peso:</strong> "             . $this->peso . " kg</p>";
        echo "<p class='dato'><strong>Altura:</strong> "           . $this->altura . " m</p>";
    }
}
