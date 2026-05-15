

// PARTE 1. Variables y operaciones básicas
<?php
// 1. Crear un script que sume dos números ingresados por el usuario
$num1 = 5;
$num2 = 10;
$suma = $num1 + $num2;
echo "La suma de $num1 y $num2 es: $suma";

// 2. Restar, multiplicar y dividir dos números.
$num3 = 10;
$num4 = 5;
$resta = $num3 - $num4;
$multiplicacion = $num3 * $num4;
$division = $num3 / $num4;
echo "La resta de $num3 y $num4 es: $resta\n
La multiplicación de $num3 y $num4 es: $multiplicacion\n
La división de $num3 y $num4 es: $division\n";

// 3. Calcular el cuadrado y el cubo de un número (potencia). 
$num5 = 3;
$cuadrado = $num5 ** 2;
$cubo = $num5 ** 3;
echo "El cuadrado de $num5 es: $cuadrado\n
El cubo de $num5 es: $cubo\n";

// 4. Convertir grados Celsius a Fahrenheit. 
$celsius = 25;
$fh = ($celsius * 9/5) + 32;
echo $celsius . " grados Celsius son " . $fh . " grados Fahrenheit\n";

// 5. Calcular el área de un triángulo. 
$base = 10;
$altura = 5;
$area1 = $base * $altura;
$area2 = $area1 / 2;
echo "El area es: " . $area2 . "\n";
?>