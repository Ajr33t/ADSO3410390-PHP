<?php
echo "<h2>Ejemplos de funciones de arreglos en PHP Grupo 1</h2>";

// ==========================================
// 1. Función array()
// ==========================================
echo "<h3>1. Función array()</h3>";
echo "<p><strong>Es la base para crear colecciones de datos. Aunque hoy en día se usan más los corchetes cortos <code>[]</code>, <code>array()</code> sigue siendo un estándar clásico.</strong></p>";

// Creamos un arreglo indexado
$frutas = array("Manzana", "Naranja", "Banano");

echo "<strong>Resultado de crear el arreglo:</strong><br>";
echo "<pre>";
print_r($frutas);
echo "</pre>";
echo "<hr>";


// ==========================================
// 2. Función asort()
// ==========================================
echo "<h3>2. Función asort()</h3>";
echo "<p><strong>Ordena un arreglo de menor a mayor (ascendente) fijándose en el valor, pero lo más importante es que no rompe el índice. La clave original sigue apuntando a su valor.</strong> </p>";

// Arreglo asociativo (Clave => Valor)
$edades = array("Juan" => 25, "Ana" => 20, "Carlos" => 30);

echo "<strong>Arreglo original:</strong><br>";
echo "<pre>";
print_r($edades);
echo "</pre>";

// Aplicamos asort()
asort($edades);

echo "<strong>Arreglo ordenado con asort() (menor a mayor edad):</strong><br>";
echo "<pre>";
print_r($edades);
echo "</pre>";
echo "<hr>";


// ==========================================
// 3. Función arsort()
// ==========================================
echo "<h3>3. Función arsort()</h3>";
echo "<p><strong>Hace lo mismo que asort(), pero a la inversa: de mayor a menor (descendente). También mantiene la asociación índice-valor intacta.</strong></p>";

// Arreglo asociativo (Clave => Valor)
$puntajes = array("Equipo A" => 45, "Equipo B" => 60, "Equipo C" => 30);

echo "<strong>Arreglo original:</strong><br>";
echo "<pre>";
print_r($puntajes);
echo "</pre>";

// Aplicamos arsort()
arsort($puntajes);

echo "<strong>Arreglo ordenado con arsort() (mayor a menor puntaje):</strong><br>";
echo "<pre>";
print_r($puntajes);
echo "</pre>";
echo "<hr>";

// ==========================================
// 4. Función chr ()
// ==========================================
echo "<h3>4. Función chr()</h3>";
echo chr(65);
echo "<hr>";

// ==========================================
// 5. Función count ()
// ==========================================
echo "<h3>5. Función count()</h3>";
$frutas = ["Manzana", "Pera", "Uva"];
echo count($frutas);
echo "<hr>";

// ==========================================
// 6. Función date ()
// ==========================================
echo "<h3>6. Función date()</h3>";
echo date("d/m/Y");
echo "<hr>";

// ==========================================
// 7. Función empty ()
// ==========================================
echo "<h3>7. Función empty()</h3>";
$nombre_usuario = "";

if (empty($nombre_usuario)) {
    echo "El campo de nombre está vacío. Por favor, complétalo.<br>";
} else {
    echo "¡Hola, " . $nombre_usuario . "! <br>";
}
// Resultado en pantalla: El campo de nombre está vacío. Por favor, complétalo.
echo "<hr>";

// ==========================================
// 8. Función explode ()
// ==========================================
echo "<h3>8. Función explode()</h3>";

$fruta_texto = "manzana,pera,banano,fresa";

// Separamos el texto usando la coma (",") como delimitador
$array_frutas = explode(",", $fruta_texto);
// Muestra el array resultante
print_r($array_frutas);

/* Resultado en pantalla:
Array
(
    [0] => manzana
    [1] => pera
    [2] => banano
    [3] => fresa
)
*/

echo "<hr>";

// ==========================================
// 9. Función base64_encode ()
// ==========================================
echo "<h3>9. Función base64_encode()</h3>";
$contrasena_original = " MiPasswordSecreto123";

// Codificamos la contraseña en Base64
$contrasena_codificada = base64_encode($contrasena_original);

echo "Texto original: " . $contrasena_original . "<br>";
echo "Texto cuodificado: " . $contrasena_codificada;
echo "<br>";
$contrasena = base64_decode($contrasena_codificada);
echo "Texto decodificado: " . $contrasena;


/* Resultado en pantalla:
Texto original: MiPasswordSecreto123
Texto codificado: TWlQYXNzd29yZFNlY3JldG8xMjM=
*/