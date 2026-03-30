<?php
session_start();
include '../../database/conexion.php';

// 1. Verificar Conexión
if (!$conexion) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'Error de conexión a la base de datos.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}

// 2. Verificar la acción y el método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'Petición inválida. Método incorrecto.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}

$movimiento_id = intval($_POST['movimiento_id']);
$encargado_ci = intval($_POST['encargado_ci']);
$supervisor_ci = intval($_POST['supervisor_ci']);
$usuario_ci = !empty($_POST['usuario_ci']) ? intval($_POST['usuario_ci']) : null;
$ubicacion_id = intval($_POST['ubicacion_id']);
$movimiento_descripcion = mysqli_real_escape_string($conexion, $_POST['movimiento_descripcion']);

// Verificar que el movimiento existe
$check_movimiento = "SELECT movimiento_id FROM movimiento WHERE movimiento_id = $movimiento_id";
$result_movimiento = mysqli_query($conexion, $check_movimiento);
if (!$result_movimiento || mysqli_num_rows($result_movimiento) == 0) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'El movimiento seleccionado no existe.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}

// Verificar que el encargado es un técnico activo
$check_encargado = "SELECT rol_id, status_id FROM usuario WHERE usuario_ci = $encargado_ci";
$result_encargado = mysqli_query($conexion, $check_encargado);
if (!$result_encargado || mysqli_num_rows($result_encargado) == 0) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'El técnico encargado no existe.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}
$encargado = mysqli_fetch_assoc($result_encargado);
if (!in_array($encargado['rol_id'], [2, 3]) || $encargado['status_id'] != 1) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'El técnico encargado no es válido o no está activo.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}

// Verificar que el supervisor es un admin o supervisor activo
$check_supervisor = "SELECT rol_id, status_id FROM usuario WHERE usuario_ci = $supervisor_ci";
$result_supervisor = mysqli_query($conexion, $check_supervisor);
if (!$result_supervisor || mysqli_num_rows($result_supervisor) == 0) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'El supervisor no existe.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}
$supervisor = mysqli_fetch_assoc($result_supervisor);
if (!in_array($supervisor['rol_id'], [1, 4]) || $supervisor['status_id'] != 1) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'El supervisor no es válido o no está activo.';
    header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
    exit;
}

// Verificar que el usuario existe si se proporciona
if ($usuario_ci) {
    $check_usuario = "SELECT usuario_ci FROM usuario WHERE usuario_ci = $usuario_ci";
    $result_usuario = mysqli_query($conexion, $check_usuario);
    if (!$result_usuario || mysqli_num_rows($result_usuario) == 0) {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'El usuario seleccionado no existe.';
        header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
        exit;
    }
}

$sql = "UPDATE movimiento SET encargado_ci = $encargado_ci, supervisor_ci = $supervisor_ci, usuario_ci = " . ($usuario_ci ? $usuario_ci : 'NULL') . ", ubicacion_id = $ubicacion_id, movimiento_descripcion = '$movimiento_descripcion' WHERE movimiento_id = $movimiento_id";

if ($conexion->query($sql) === TRUE) {
    $_SESSION['alert_type'] = 'success';
    $_SESSION['alert_message'] = 'Movimiento actualizado exitosamente.';
} else {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'Error al actualizar el movimiento: ' . $conexion->error;
}

header("Location: ../dashboard.php?view=tecnicos/lista_movimientos");
exit;
?>
