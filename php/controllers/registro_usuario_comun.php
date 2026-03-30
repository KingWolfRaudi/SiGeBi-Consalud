<?php
include '../../database/conexion.php';
include '../../database/validaciones_servidor.php';
session_start();

// Verificar sesión y permisos
$rol_id = isset($_SESSION['rol_id']) ? (int)$_SESSION['rol_id'] : 0;
if (!in_array($rol_id, [1, 2])) { // Admin y Supervisor
    header('Location: ../dashboard.php?view=comunes/home');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ci = $_POST['usuario_ci'];
    $nac = $_POST['usuario_ci_nac'];
    $nombre = mysqli_real_escape_string($conexion, $_POST["usuario_nombre"]);
    $apellido = mysqli_real_escape_string($conexion, $_POST["usuario_apellido"]);
    $cargo = mysqli_real_escape_string($conexion, $_POST["usuario_cargo"]);
    $ubicacion = intval($_POST["ubicacion_id"]);

    // Validar CI
    $validacion_ci = validar_cedula_servidor($ci, $nac);
    if (!$validacion_ci['valido']) {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = "Error de validación de Cédula: " . $validacion_ci['mensaje'];
        header("Location: ../dashboard.php?view=supervisor/usuarios_comunes");
        exit;
    }
    $ci = $conexion->real_escape_string($ci);
    $nac = $conexion->real_escape_string($nac);

    // Verificar duplicados
    $query_ci = "SELECT 1 FROM usuario WHERE usuario_ci = '$ci'";
    $usuario_ci_duplicado = $conexion->query($query_ci)->num_rows > 0;

    if ($usuario_ci_duplicado) {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'La cédula ya está registrada.';
        header('Location: ../dashboard.php?view=supervisor/usuarios_comunes');
        exit;
    }

    // Insertar usuario común con rol_id=5 y status_id=1
    $sql = "INSERT INTO usuario (usuario_ci, usuario_ci_nac, usuario_nombre, usuario_apellido, usuario_cargo, rol_id, departamento_id, status_id)
            VALUES ('$ci', '$nac', '$nombre', '$apellido', '$cargo', 5, $ubicacion, 1)";

    if (mysqli_query($conexion, $sql)) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Usuario común registrado correctamente.';
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al registrar el usuario común: ' . mysqli_error($conexion);
    }

    header("Location: ../dashboard.php?view=supervisor/usuarios_comunes");
    exit;
}
?>
