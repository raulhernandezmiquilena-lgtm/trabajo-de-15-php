<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
 
    if (empty($_POST['usuario']) || empty($_POST['email']) || empty($_POST['contrasena'])) {
        
        
        $error_message = "Error: Todos los campos (usuario, email y contraseña) son obligatorios.";
        
        header("Location: index.html?error=" . urlencode($error_message));
        exit(); 
        
    } else {
  
        $datos_usuario = array(
            'usuario' => htmlspecialchars($_POST['usuario']),
            'email' => htmlspecialchars($_POST['email']),
            'contrasena' => htmlspecialchars($_POST['contrasena']) 
        );
        
      
        echo "<h1>Registro Exitoso</h1>";
        echo "<p>La información del usuario se ha almacenado correctamente en un array asociativo:</p>";
    
        echo "<pre>";
        print_r($datos_usuario);
        echo "</pre>";
    }

} else {
   
    header("Location: index.html");
    exit();
}
?>