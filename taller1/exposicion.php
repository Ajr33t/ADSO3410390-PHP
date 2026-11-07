<?php
echo "<h2>Ejemplos de funciones de arreglos en PHP</h2>";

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
