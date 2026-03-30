<?php
include '../../database/conexion.php';
include '../../database/validaciones_servidor.php';
session_start();

$rol_id = isset($_SESSION['rol_id']) ? (int)$_SESSION['rol_id'] : 0;
if ($rol_id !== 1) {
    header('Location: ../dashboard.php?view=comunes/home');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["usuario_id"]);
    $ci = $_POST['usuario_ci'];
    $nac = $_POST['usuario_ci_nac'];
    $nombre = mysqli_real_escape_string($conexion, $_POST["usuario_nombre"]);
    $apellido = mysqli_real_escape_string($conexion, $_POST["usuario_apellido"]);
    $cargo = mysqli_real_escape_string($conexion, $_POST["usuario_cargo"]);
    $user = mysqli_real_escape_string($conexion, $_POST["usuario_user"]);
    $rol = intval($_POST["rol_id"]);
    $ubicacion = intval($_POST["ubicacion_id"]);
    $clave = $_POST["usuario_clave"];

    $validacion_ci = validar_cedula_servidor($ci, $nac);
    if (!$validacion_ci['valido']) {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = "Error de validación de Cédula: " . $validacion_ci['mensaje'];
        header("Location: ../dashboard.php?view=admin/usuarios");
        exit;
    }
    $ci = $conexion->real_escape_string($ci);
    $nac = $conexion->real_escape_string($nac);

    // Verificar duplicados, excluyendo el usuario actual
    $query_user = "SELECT 1 FROM usuario WHERE usuario_user = '$user' AND usuario_id != $id";
    $query_ci = "SELECT 1 FROM usuario WHERE usuario_ci = '$ci' AND usuario_id != $id";

    $usuario_user_duplicado = $conexion->query($query_user)->num_rows > 0;
    $usuario_ci_duplicado = $conexion->query($query_ci)->num_rows > 0;

    if ($usuario_user_duplicado || $usuario_ci_duplicado) {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'El usuario o la cédula ya están registrados por otro usuario.';
        header('Location: ../dashboard.php?view=admin/usuarios');
        exit;
    }

    $clave = mysqli_real_escape_string($conexion, $clave);

    $sql = "UPDATE usuario SET
        usuario_ci='$ci',
        usuario_ci_nac='$nac',
        usuario_nombre='$nombre',
        usuario_apellido='$apellido',
        usuario_cargo='$cargo',
        usuario_user='$user',
        rol_id=$rol";

    if (!empty($clave)) {
        $sql .= ", usuario_clave='$clave'";
    }

    $sql .= ", departamento_id=$ubicacion WHERE usuario_id=$id LIMIT 1";

    if (mysqli_query($conexion, $sql)) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Usuario actualizado correctamente.';
        // Si el usuario actualizó su propio perfil, actualizar la sesión
        if ($id == $_SESSION['usuario_id']) {
            $_SESSION['rol_id'] = $rol;
        }
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al actualizar el usuario: ' . mysqli_error($conexion);
    }

    header("Location: ../dashboard.php?view=admin/usuarios");
    exit;
}
?>
