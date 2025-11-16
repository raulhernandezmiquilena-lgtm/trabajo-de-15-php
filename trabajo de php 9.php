<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saludo PHP</title>
</head>
<body>

    <?php
     if (isset($_GET['nombre'])) {
         $nombre_usuario = htmlspecialchars($_GET['nombre']);
               echo "<h1>Hola " . $nombre_usuario . "</h1>";
    } else {
            echo "<h1>Error: El parámetro 'nombre' no fue proporcionado.</h1>";
    }
    ?>

    <a href="index.html">Volver al formulario</a>

</body>
</html>