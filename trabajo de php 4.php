<?php

$estudiante = array(
    "Nombre" => "Juan",
    "Apellido" => "Pérez",
    "Edad" => 20,
    "Curso" => "Programación Web",
    "Promedio" => 8.5
);

foreach ($estudiante as $clave => $valor) {

    echo $clave . ": " . $valor  . "\n";
}
?>