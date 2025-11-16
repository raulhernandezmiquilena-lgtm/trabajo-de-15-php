<?php


$configuracion_default = ['tema' => 'claro', 'idioma' => 'es', 'notificaciones' => true];
$configuracion_usuario = ['tema' => 'oscuro', 'zona_horaria' => 'UTC'];

echo "<h3> Originales</h3>";
echo "Configuración Default: <pre>" . print_r($configuracion_default, true) . "</pre>";
echo "Configuración Usuario: <pre>" . print_r($configuracion_usuario, true) . "</pre>";


$configuracion_final = array_merge($configuracion_default, $configuracion_usuario);

echo "<h3>Resultado </h3>";
echo "Configuración Final  <pre>" . print_r($configuracion_final, true) . "</pre>";


$diferencias_con_final = array_diff_assoc($configuracion_default, $configuracion_final);

echo "<h3>Resultado </h3>";
echo "Configuraciones en \$default que son diferentes (en clave y valor) al array final: <pre>" . print_r($diferencias_con_final, true) . "</pre>";
?>