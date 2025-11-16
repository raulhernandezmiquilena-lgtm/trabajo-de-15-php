<?php

function calcularPromedio($numeros) {
    if (count($numeros) === 0) {
          return 0.0; 
    }
    
     $sumaTotal = array_sum($numeros);
     
     $cantidadElementos = count($numeros);
     
     $promedio = $sumaTotal / $cantidadElementos;
     
     return $promedio;
}

$calificaciones = [85, 90, 78, 92, 88];
$promedioTotal = calcularPromedio($calificaciones);

echo "El promedio de las calificaciones es: " . $promedioTotal;

echo "\n";

$numerosVacios = [];
$promedioVacio = calcularPromedio($numerosVacios);

echo "El promedio del array vacío es: " . $promedioVacio;
?>