<?php

$numeros = [5, 8, 12, 4, 15];


$duplicar = fn($numero) => $numero * 2;

$array_duplicado = array_map($duplicar, $numeros);


$mayor_a_diez = fn($numero) => $numero > 10;


$array_filtrado = array_filter($numeros, $mayor_a_diez);



echo "<h2>Array Original:</h2>";

echo "<pre>";
print_r($numeros);
echo "</pre>";

echo "<h2>Array Duplicado (usando array_map):</h2>";
echo "<pre>";
print_r($array_duplicado);
echo "</pre>";

echo "<h2>Array Filtrado (usando array_filter - números > 10):</h2>";
echo "<pre>";
print_r($array_filtrado);
echo "</pre>";
?>