<?php

$productos = array(
    array(
        'id' => 101,
        'nombre' => 'Cámara Digital',
        'precio' => 250.75
    ),
    array(
        'id' => 102,
        'nombre' => 'Tarjeta de Memoria 64GB',
        'precio' => 15.99
    ),
    array(
        'id' => 103,
        'nombre' => 'Trípode',
        'precio' => 45.00
    )
);

echo "--- Producto ----\n";
echo "El nombre del segundo producto es: " . $productos[1]['nombre'] . "\n\n";
echo "--- Requerimiento 2: Listado de todos los productos ---\n";
foreach ($productos as $producto) {
    
        echo "Nombre: " . $producto['nombre'] . " | Precio: $" . number_format($producto['precio'], 2) . "\n";
}
?>