<?php
echo "<strong>" . "EJERCICIO 01" . "</strong>";
echo "<br>";
echo "Diferentes tipos de fechas y horas";
echo "<br>";
echo "<br>";


echo date('Y-m-d H:i:s'); // 2026-10-26 12:22:15
echo "<br>";

echo date('Y-m-d'); // 2026-10-26
echo "<br>";

echo date('d-m-Y H:i:s'); // 26-10-2026 12:22:15
echo "<br>";

echo date('l, j F \o\f Y');     // Monday, 26 October of 2026
echo "<br>";

echo date('d/m/y');       // 26/10/26
echo "<br>";

echo date('j/n/Y');       // 26/10/2026
echo "<br>";

echo date('D, M j, Y');   // Mon, Oct 26, 2026 
echo "<br>";

echo date('g:i a');       // 12:19 pm 
echo "<br>";

echo date('h:i:s A');     // 12:19:15 PM
echo "<br>";

echo date('H:i:s.v');     // 12:19:15.000
echo "<br>";

echo date('F Y');         // October 2026 
echo "<br>";

echo date('\W\e\e\k W');  // Week 44 
echo "<br>";

echo date('\D\i\a z \d\e\l\ \a\ñ\o'); // DIA 298 DEL AÑO
echo "<hr>";

//------------------------- EJERCICIO 02 ------------------------------
echo "<strong>" . "EJERCICIO 02" . "</strong>";
echo "<br>";
echo "Función gettype()";
echo "<br>";
echo "<br>";


$a = 5;
$b = "Hola";
$c = 5.7;
$d = true;

echo "a = $a = ", gettype($a);
echo "<br>";
echo "b = $b = ", gettype($b);
echo "<br>";
echo "c = $c = ", gettype($c);
echo "<br>";
echo "d = $d = ", gettype($d);
echo "<hr>";

//------------------------- EJERCICIO 03 ------------------------------
echo "<strong>" . "EJERCICIO 03" . "</strong>";
echo "<br>";
echo "Función isset()";
echo "<br>";
echo "<br>";

echo "\$b=$b";
echo "<br>";

if (isset($b)) {
    echo "La Variable b se encuentra definida como: " . $b;
} else {
    echo "La variable b no se encuentra definida o es nula";
}
echo "<hr>";

//------------------------- EJERCICIO 04 ------------------------------
echo "<strong>" . "EJERCICIO 04" . "</strong>";
echo "<br>";
echo "Función unset()";
echo "<br>";
echo "<br>";

unset($b);
if (isset($b)) {
    echo "La Variable b se encuentra definida como: " . $b;
} else {
    echo "La variable b no se encuentra definida o es nula";
}
echo "<hr>";

//------------------------- EJERCICIO 05 ------------------------------
echo "<strong>" . "EJERCICIO 05" . "</strong>";
echo "<br>";
echo "Función empty()";
echo "<br>";
echo "<br>";

if (empty($c)) {
    echo "La variable c esta vacia";
} else {
    echo "La variable c tiene contenido: " . $c;
}
echo "<hr>";

//------------------------- EJERCICIO 06 ------------------------------
echo "<strong>" . "EJERCICIO 06" . "</strong>";
echo "<br>";
echo "Array Escalar";
echo "<br>";
echo "<br>";

$nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];

echo "<pre>";
print_r($nombres);
echo "</pre>";
echo "<br>";

echo "Funcion sort";
sort($nombres);

echo "<pre>";
print_r($nombres);
echo "</pre>";


echo "Funcion rsort";
rsort($nombres);

echo "<pre>";
print_r($nombres);
echo "</pre>";
echo "<hr>";

//------------------------- EJERCICIO 07 ------------------------------
echo "<strong>" . "EJERCICIO 07" . "</strong>";
echo "<br>";
echo "Array Asociativo";
echo "<br>";
echo "<br>";

$lista = ["Camisa" => 48, "Pantalon" => 75, "Chaqueta" => 26, "Gorra" => 35, "Camiseta" => 45, "Medias" => 22, "Correa" => 17, "Zapatos" => 15];

echo "<pre>";
print_r($lista);
echo "</pre>";
echo "<br>";

echo "Funcion ksort";
ksort($lista);

echo "<pre>";
print_r($lista);
echo "</pre>";


echo "Funcion krsort";
krsort($lista);

echo "<pre>";
print_r($lista);
echo "</pre>";
echo "<hr>";

//------------------------- EJERCICIO 08 ------------------------------
echo "<strong>" . "EJERCICIO 08" . "</strong>";
echo "<br>";
echo "Función substr()";
echo "<br>";
echo "<br>";

$cadena = "Devuelve una parte del string definida por los parametros start y
length.";

$subcadena=substr($cadena,30,27);
echo "$subcadena";
echo "<hr>";

//------------------------- EJERCICIO 09 ------------------------------
echo "<strong>" . "EJERCICIO 09" . "</strong>";
echo "<br>";
echo "Función mb_strlen()";
echo "<br>";
echo "<br>";

$frase="El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
$subfrase=mb_strlen($frase);
echo ("La frase \"$frase\" tiene el siguiente numero de caracteres: ". $subfrase);
echo "<hr>";

//------------------------- EJERCICIO 10 ------------------------------
echo "<strong>" . "EJERCICIO 10" . "</strong>";
echo "<br>";
echo "Función explode()";
echo "<br>";
echo "<br>";

$frase10="Rosa*Juan*Pedro*Jose";
echo "$frase10";
echo "<br>";

$nombres10=explode("*", $frase10);

echo "<pre>";
print_r($nombres10);
echo "</pre>";
echo "<hr>";

//------------------------- EJERCICIO 11 ------------------------------
echo "<strong>" . "EJERCICIO 11" . "</strong>";
echo "<br>";
echo "Función strtr()";
echo "<br>";
echo "<br>";

$frase11="PHP es un lenguaje de programación interpretado, diseñado originalmente para la
creación de páginas web dinámicas.";
echo "$frase11";
echo "<br>";

$frase11r=strtr($frase11,"aeiou","AEIOU");
echo "$frase11r";
echo "<hr>";

//------------------------- EJERCICIO 12 ------------------------------
echo "<strong>" . "EJERCICIO 12" . "</strong>";
echo "<br>";
echo "Función ucfirst()";
echo "<br>";
echo "<br>";

$nombre="alejandro";
echo "nombre: $nombre";
echo "<br>";

echo "Nombre con la incial en mayuscula: ";
echo ucfirst($nombre);
echo "<hr>";

//------------------------- EJERCICIO 13 ------------------------------
echo "<strong>" . "EJERCICIO 13" . "</strong>";
echo "<br>";
echo "Función strtolower()";
echo "<br>";
echo "<br>";

$email= "RUATOROALEJANDRO1@GMAIL.COM";
echo "correo en mayuscula: $email";
echo "<br>";

echo "Correo en minuscula: ";
echo strtolower($email);
echo "<hr>";

//------------------------- EJERCICIO 14 ------------------------------
echo "<strong>" . "EJERCICIO 14" . "</strong>";
echo "<br>";
echo "Función strlen()";
echo "<br>";
echo "<br>";

$nombre14="Alejandro";
echo "$nombre14";
echo "<br>";

echo "El nombre $nombre14 tiene el siguiente nuemro de letras: ";
echo strlen($nombre14);
echo "<hr>";

//------------------------- EJERCICIO 15 ------------------------------
echo "<strong>" . "EJERCICIO 15" . "</strong>";
echo "<br>";
echo "Función strstr()";
echo "<br>";
echo "<br>";

$email15="ruatoroalejandro1@gmail.com";
echo "El correo es el siguiente: $email15";
echo "<br>";

echo "El correo sin @ y sin dominio es: ";
echo strstr($email15, "@", true);
echo "<hr>";

//------------------------- EJERCICIO 16 ------------------------------
echo "<strong>" . "EJERCICIO 16" . "</strong>";
echo "<br>";
echo "Función str_replace()";
echo "<br>";
echo "<br>";

$frase16= "aprendiendo a programar en PHP en el SENA";
echo $frase16;
echo "<br>";

$resultado16= str_replace(["a","e","i"],["@", "3", "1"], $frase16);
echo $resultado16;
echo "<hr>";

//------------------------- EJERCICIO 17 ------------------------------
echo "<strong>" . "EJERCICIO 17" . "</strong>";
echo "<br>";
echo "Función strpos()";
echo "<br>";
echo "<br>";

$email17="ruatoroalejandro1@gmail.com";
echo $email17;
echo "<br>";

echo "El @ se encuentra en la posción: ";
echo strpos($email17, "@");
echo "<hr>";

//------------------------- EJERCICIO 18 ------------------------------
echo "<strong>" . "EJERCICIO 18" . "</strong>";
echo "<br>";
echo "Función sqrt()";
echo "<br>";
echo "<br>";

$peso=64;
echo "El peso es de $peso Kg";
echo "<br>";

echo "La raiz cuadrada del peso es de: ";
echo sqrt($peso);
echo "<hr>";

//------------------------- EJERCICIO 19 ------------------------------
echo "<strong>" . "EJERCICIO 19" . "</strong>";
echo "<br>";
echo "Función substr()";
echo "<br>";
echo "<br>";

$nombre19="Alejandro";
echo "El nombre es: $nombre19";
echo "<br>";

echo "Los últimos 4 caracteres de $nombre19 son: ";
echo substr($nombre19, -4);
echo "<hr>";

//------------------------- EJERCICIO 20 ------------------------------
echo "<strong>" . "EJERCICIO 20" . "</strong>";
echo "<br>";
echo "Función in_array()";
echo "<br>";
echo "<br>";

$nombres20 = ["Alejandro", "Mateo", "Valentina", "Santiago", "Luciana", "Daniel", "Sofía"];

echo "<pre>";
print_r($nombres20);
echo "</pre>";

$nombre_ingresado20 = "Valentina";
echo "El nombre ingresado es: $nombre_ingresado20";
echo "<br>";

if (in_array($nombre_ingresado20, $nombres20)) {
    echo "El nombre $nombre_ingresado20 ya existe en la lista.";
} else {
    echo "El nombre $nombre_ingresado20 NO existe en la lista.";
}
echo "<br>";

$nombre_ingresado200 = "Ricardo";
echo "El nombre ingresado es: $nombre_ingresado200";
echo "<br>";

if (in_array($nombre_ingresado200, $nombres20)) {
    echo "El nombre $nombre_ingresado200 ya existe en la lista.";
} else {
    echo "El nombre $nombre_ingresado200 NO existe en la lista.";
}

