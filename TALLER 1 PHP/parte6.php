// 6. Arreglos (listas)
<?php
// 26. Crear un arreglo de 5 nombres y mostrarlos.
$nombres = ["Sebastian", "Majo", "Henao", "Andres", "Alejandro"];
foreach ($nombres as $nombre) {
    echo $nombre . "\n";
}

// 27. Recorrer un arreglo con foreach. 
$frutas = ["Manzana", "Pera", "Uva", "Mango"];
foreach ($frutas as $fruta) {
    echo $fruta . "\n";
}

// 28. Buscar un elemento dentro de un arreglo.
$numeros = [5, 8, 10, 15, 20];
$buscar = 10;
if (in_array($buscar, $numeros)) {
    echo "El número esta\n";
} else {
    echo "El número no esta en el arreglo\n";
}

// 29. Calcular el promedio de un arreglo de números. 
$notas = [4.5, 3.0, 2.5];
$promedio = array_sum($notas) / count($notas);
echo "El promedio es: " . $promedio . "\n";

// 30. Ordenar un arreglo de menor a mayor. 
$numeros30 = [8, 33, 1, 29, 4];
sort($numeros30);
foreach ($numeros30 as $numero30) {
    echo $numero30 . "\n";
}
?>