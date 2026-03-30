<?php
include '../../database/conexion.php'; 
include '../../database/validaciones_servidor.php'; // <--- ¡CAMBIO 1: Incluir el validador!
session_start();

// 1. Verificar sesión y permisos
// Es crucial que solo los administradores accedan a esto
$rol_id = isset($_SESSION['rol_id']) ? (int)$_SESSION['rol_id'] : 0; 
if ($rol_id !== 1) { // Solo si es Administrador (Rol ID 1)
    header('Location: ../dashboard.php?view=comunes/home');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    $action = $_POST['action'];

    if ($action === 'crear_usuario') {

        // 3. Obtener los datos sin sanitizar aún para la validación
        $usuario_ci_post = $_POST['usuario_ci'] ?? ''; // Asumimos que recibes 'usuario_ci'
        $usuario_ci_nac = $_POST['usuario_ci_nac'] ?? '';

        // APLICAR LA VALIDACIÓN DEL SERVIDOR
        $validacion_ci = validar_cedula_servidor($usuario_ci_post, $usuario_ci_nac); // <--- ¡CAMBIO 2: Aplicar la validación con nacionalidad!

        if (!$validacion_ci['valido']) {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = "Error de validación de Cédula: " . $validacion_ci['mensaje'];
            header('Location: ../dashboard.php?view=admin/usuarios'); // Redirige con el mensaje de error
            exit();
        }

        $usuario_ci = $conexion->real_escape_string($usuario_ci_post);
        $usuario_ci_nac = $conexion->real_escape_string($usuario_ci_nac);

        // Obtener y sanitizar los datos
        $usuario_user = $conexion->real_escape_string($_POST['usuario_user']);
        $usuario_nombre = $conexion->real_escape_string($_POST['usuario_nombre']);
        $usuario_apellido = $conexion->real_escape_string($_POST['usuario_apellido']);
        $usuario_cargo = $conexion->real_escape_string($_POST['usuario_cargo']);
        $rol_id_nuevo = (int)$_POST['rol_id'];
        $ubicacion_id = (int)$_POST['ubicacion_id'];
        $usuario_clave_plain = $_POST['usuario_clave'];
        $usuario_clave = $conexion->real_escape_string($usuario_clave_plain);

        // Verificar duplicados
        $query_user = "SELECT 1 FROM usuario WHERE usuario_user = '$usuario_user'";
        $query_ci = "SELECT 1 FROM usuario WHERE usuario_ci = '$usuario_ci'";

        $usuario_user_duplicado = $conexion->query($query_user)->num_rows > 0;
        $usuario_ci_duplicado = $conexion->query($query_ci)->num_rows > 0;

        if ($usuario_user_duplicado || $usuario_ci_duplicado) {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'El usuario o la cédula ya están registrados.';
            header('Location: ../dashboard.php?view=admin/usuarios');
            exit;
        }

        $sql = "INSERT INTO usuario (
            usuario_ci,
            usuario_ci_nac,
            usuario_user,
            usuario_nombre,
            usuario_apellido,
            usuario_cargo,
            usuario_clave,
            rol_id,
            status_id,
            departamento_id
        ) VALUES (
            '$usuario_ci',
            '$usuario_ci_nac',
            '$usuario_user',
            '$usuario_nombre',
            '$usuario_apellido',
            '$usuario_cargo',
            '$usuario_clave',
            $rol_id_nuevo,
            1,
            $ubicacion_id
        )";
        
        if ($conexion->query($sql) === TRUE) {

            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = "Usuario '{$usuario_user}' creado exitosamente.";
            header('Location: ../dashboard.php?view=admin/usuarios');
            exit();
        } else {

            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = "Error al crear el usuario: " . $conexion->error;
            header('Location: ../dashboard.php?view=admin/usuarios');
            exit();
        }
    }
}
header('Location: ../php/dashboard.php?view=comunes/home');
exit();

?>