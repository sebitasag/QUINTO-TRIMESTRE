// 4. Bucles FOR
<?php
// 16. Imprimir números del 1 al 10. 
for ($i = 1; $i <= 10; $i++) {
    echo $i . "\n";
}

// 17. Mostrar la tabla de multiplicar de un número.
$num17 = 2; // tabla del 2
for ($tabla = 1; $tabla <= 10; $tabla++) {
    echo $num17 . " x " . $tabla . " = " . ($num17 * $tabla) . "\n";
}

// 18. Sumar los números del 1 al 100. 
$suma18 = 0;
for ($i = 1; $i <= 100; $i++) {
    $suma18 += $i;
}
echo "La suma de los números del 1 al 100 es: " . $suma18 . "\n";

// 19. Mostrar solo números pares del 1 al 50. 
for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        echo $i . "\n";
    }
}

// 20. Crear un contador regresivo (10 a 1). 
for ($i = 10; $i >= 1; $i--) {
    echo $i . "\n";
}
?>