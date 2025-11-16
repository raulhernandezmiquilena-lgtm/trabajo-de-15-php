<?php

$calificaciones = array(
    'Ana' => 95,
    'Luis' => 70,
    'Zoe' => 85,
    'Carlos' => 60,
    'Elena' => 90
);


function imprimir_array($array) {
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}


echo "<h3>Array Original:</h3>";
imprimir_array($calificaciones);


asort($calificaciones);
echo " Ordenado por Calificación ";
imprimir_array($calificaciones);

ksort($calificaciones);
echo "Ordenado por Nombre ";
imprimir_array($calificaciones);
?>