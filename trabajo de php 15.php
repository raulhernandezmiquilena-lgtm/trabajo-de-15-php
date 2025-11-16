<?php

/**
 * 
 */
class Producto {
    /**
     * @var array Atributo donde se almacenan los datos del producto.
     */
    private $propiedades = [];

    /**
     * 
     * 
     * @param array $datos Array asociativo con los datos iniciales del producto (nombre, precio, etc.).
     */
    public function __construct(array $datos) {
        $this->propiedades = $datos;
    }

    /**
     * Método para obtener el valor de una propiedad específica.
     * 
     * @param string $clave La clave de la propiedad a buscar (ej: 'nombre', 'precio').
     * @return mixed|null 
     */
    public function getPropiedad($clave) {
        if (array_key_exists($clave, $this->propiedades)) {
            return $this->propiedades[$clave];
        } else {
         
            return null;
        }
    }
}


$datos_producto = [
    'nombre' => 'Laptop Gamer',
    'precio' => 1200.50,
    'sku' => 'LG-2024-001',
    'disponible' => true
];


$mi_producto = new Producto($datos_producto);


echo "Nombre del producto: " . $mi_producto->getPropiedad('nombre') . "<br>";
echo "Precio del producto: $" . $mi_producto->getPropiedad('precio') . "<br>";
echo "SKU: " . $mi_producto->getPropiedad('sku') . "<br>";
?>