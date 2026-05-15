// PARTE 2. Condicionales (if, else, elseif)

<?php
// 6. Verificar si un número es par o impar.
$num6 = 4;
if ($num6 % 2 == 0) {
    echo $num6 . " es un número par.\n";
} else {
    echo $num6 . " es un número impar.\n";
}

// 7. Determinar si una persona es mayor de edad. 
$num7 = 17;
if ($num7 > 17) {
    echo "Eres mayor de edad.\n";
} else {
    echo "Eres menor de edad.\n";
}

// 8. Comparar dos números y mostrar el mayor. 
$num8a = 5;
$num8b = 2;
if ($num8a > $num8b) {
    echo $num8a . " es mayor\n";
} elseif ($num8a < $num8b) {
    echo $num8b . " es mayor\n";
} else {
    echo " son iguales.\n";
}

// 9. Calcular el promedio de 3 notas y decir si aprueba (>=3.0). 
$nota1 = 4.5;
$nota2 = 3.0;
$nota3 = 2.5;
$promedio = ($nota1 + $nota2 + $nota3) / 3;
if ($promedio >= 3.0) {
    echo "Aprueba\n";
} else {
    echo "No aprueba, lo siento!\n";
}

// 10. Validar si una contraseña es correcta (valor fijo). 
$contra = "HOLA2026";
if (strtoupper($contra) == "HOLA2026") {
    echo "Contraseña correcta\n";
} else {
    echo "Contraseña incorrecta\n";
}

?>