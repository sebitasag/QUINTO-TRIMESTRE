// PARTE 5. Bucles WHILE

<?php

// 21. Pedir números hasta que el usuario ingrese 0. 
$num21 = 5;
while ($num21 != 0) {
    echo "El número es: " . $num21 . "\n";
    $num21--;
}
echo "Ingresaste 0\n";

// 22.  Mostrar números del 1 al 20 usando while. 
$num22 = 1;
while ($num22 <= 20) {
    echo $num22 . "\n";
    $num22++;
}

// 23. Sumar números hasta que la suma supere 100.
$suma23 = 0;
while ($suma23 <= 100) {
    $suma23 += 10;
    echo $suma23 . "\n";
}
echo "La suma supero 100.\n";

// 24. Validar contraseña hasta que sea correcta.
$contra24 = "hola";
while ($contra24 != "HOLA2026") {
    echo "Contraseña incorrecta\n";
    $contra24 = "HOLA2026";
}
echo "Contraseña correcta\n";

// 25. Contar cuántos números son mayores a 10. 
$numeros25 = [5, 12, 3, 18, 7];
$contador25 = 0;        
foreach ($numeros25 as $num) {
    if ($num > 10) {
        $contador25++;
    }
}
echo "lOS numeros mayores son: " . $contador25 . "\n";

?>