<?php
$estudiante = [
    'nombre'   => 'Juan',
    'apellido' => 'Pérez',
    'edad'     => 20,
    'curso'    => 'programacion',
];

echo "Nombre del estudiante: " . $estudiante['nombre'] . " " . $estudiante['apellido'];
?>

<?php

$estudiante = [
    'nombre'   =>  'Juan',
    'apellido' => 'Pérez',
    'edad'     => 20,
    'curso'    => 'programacion',
];


$estudiante['edad'] = 21;

$estudiante['promedio'] = 16.9;

print_r($estudiante);
?>