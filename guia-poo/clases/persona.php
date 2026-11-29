<?php
class Persona
{
    public $nombre;
    public $apellido;
    public $edad;
    public function __construct($nombre, $apellido, $edad)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->edad = $edad;
    }

    //METODO
    public function __destruct()
    {
        echo 'Objeto destruido';
    }

    
    public function saludar()
    {
        return "Hola, soy " . $this->nombre . " " . $this->apellido . " y tengo " . $this->edad . " años ";;
    }

    //CONSTRUCTOR
    // public function __construct()
    // {
    //     echo "Se acaba de crear el objeto persona";
    // }
}
