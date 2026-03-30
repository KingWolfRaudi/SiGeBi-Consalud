<?php
include 'database/conexion.php'; 
session_start();

$error_message = null; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
    if (!$conexion) {
        $error_message = 'Error al conectar con la base de datos.';
    } else {

        $usuariodb = $conexion->real_escape_string($_POST['usuario_user']);
        $clavedb = $conexion->real_escape_string($_POST['usuario_clave']);

        // --- INICIO DE MODIFICACIÓN ---

        $sql = "
            SELECT 
                u.usuario_user,
                u.usuario_nombre, 
                u.usuario_apellido,
                u.rol_id, 
                r.rol_nombre 
            FROM 
                usuario u
            INNER JOIN 
                rol r ON u.rol_id = r.rol_id
            WHERE 
                u.usuario_user = '$usuariodb' AND u.usuario_clave = '$clavedb' 
            LIMIT 1
        ";
        $resultado = $conexion->query($sql);
        
        if ($resultado && $resultado->num_rows === 1) {
            $fila = $resultado->fetch_assoc(); // Obtenemos la fila de datos

            $_SESSION['usuario_user'] = $fila['usuario_user'];
            $_SESSION['rol_nombre'] = $fila['rol_nombre']; // ¡Nuevo! Guardamos el nombre del rol en la sesión
            $_SESSION['usuario_nombre'] = $fila['usuario_nombre'];   // ¡Nuevo!
            $_SESSION['usuario_apellido'] = $fila['usuario_apellido']; // ¡Nuevo!
            $_SESSION['rol_id'] = $fila['rol_id'];

            header("Location: php/dashboard.php?view=comunes/home"); 
            exit();
        } else {
        // --- FIN DE MODIFICACIÓN ---

            $error_message = 'Usuario o clave incorrectos. Por favor, inténtelo de nuevo.';
        }
        
        $conexion->close();
    }
}


include 'index.html';

?>