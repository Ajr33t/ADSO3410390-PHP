<?php
require_once "clases/persona.php";
//CREAMOS EL OBJETO
$persona = new persona("Alejandro","Rua", 17);
//LLENAMOS LAS PROPIEDADES
// $persona->nombre = "Alejandro";
// $persona->apellido = "Rua";
// $persona->edad = "17";

//SE IMPRIME EL RESULTADO
echo "<br>";
echo "//Clase Persona <br>";
echo "Nombre: " . $persona->nombre . "<br>";
echo "Apellido: " . $persona->apellido . "<br>";
echo "edad: " . $persona->edad . "<br><br>";

//IMPRIMIR METODO
echo "//Metodo <br>";
echo $persona->saludar();
echo "<br>";


//DESTRUIR EL OBJETO
unset($persona);
