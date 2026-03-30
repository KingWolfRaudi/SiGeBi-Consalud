<?php
// Archivo: conexion.php

    $host="localhost";
    $usuario="root";
    $contraseña="";
    $base_de_datos="bienes";
    
    // Conectar usando mysqli
    $conexion = mysqli_connect($host, $usuario, $contraseña, $base_de_datos);

    // Revisar la conexión SIN usar die() ni imprimir mensajes de error
    if (mysqli_connect_errno()) {
        // En caso de fallo, establecemos $conexion a false para que los otros scripts lo detecten.
        // Opcional: Puedes registrar el error en un archivo de log si lo necesitas.
        $conexion = false; 
    } else {
        // Si la conexión es exitosa, establecemos el charset
        mysqli_set_charset($conexion, "utf8");
    }
    // El script termina aquí sin detener la ejecución de usuarios.html
?>