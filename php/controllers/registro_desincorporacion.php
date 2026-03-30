<?php
session_start();
include '../../database/conexion.php';

function sendErrorResponse($message) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = $message;
    header("Location: ../../php/dashboard.php?view=admin/desincorporacion");
    exit;
}

// Verificar Conexión
if (!$conexion) {
    sendErrorResponse('Error de conexión a la base de datos.');
}

// 2. Verificar la acción y el método
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (isset($_POST['action']) && $_POST['action'] !== 'desincorporar_bien')) {
    sendErrorResponse('Petición inválida. Acción o método incorrecto.');
}

// Recibir y Limpiar Datos
$admin_ci = isset($_POST['admin_ci']) ? mysqli_real_escape_string($conexion, $_POST['admin_ci']) : '';
$tecnico_ci = isset($_POST['tecnico_ci']) ? mysqli_real_escape_string($conexion, $_POST['tecnico_ci']) : '';
$bien_serie = isset($_POST['bien_serie']) ? mysqli_real_escape_string($conexion, $_POST['bien_serie']) : '';
$desincorporacion_fecha = isset($_POST['desincorporacion_fecha']) ? mysqli_real_escape_string($conexion, $_POST['desincorporacion_fecha']) : date("Y-m-d");
$fecha_completa = $desincorporacion_fecha . " " . date("H:i:s");
$motivo = isset($_POST['motivo']) ? mysqli_real_escape_string($conexion, $_POST['motivo']) : '';

// Validación de Campos Mínima
if (empty($admin_ci) || empty($tecnico_ci) || empty($bien_serie) || empty($desincorporacion_fecha)) {
    sendErrorResponse('Faltan campos obligatorios (CI, Serie, Ubicación o Fecha de Desincorporacion).');
}

// Verificar existencia de Usuario y Bien
$sql_bien = "SELECT bien_id FROM bien WHERE bien_serie = '$bien_serie' LIMIT 1";
$resultado_bien = $conexion->query($sql_bien);
if ($resultado_bien->num_rows === 0) {
    sendErrorResponse("El Bien con serie '$bien_serie' no está registrado.");
}

$bien_data = $resultado_bien->fetch_assoc();
$bien_id = $bien_data['bien_id'];

$sql_usuario = "SELECT usuario_ci FROM usuario WHERE usuario_ci = '$admin_ci' LIMIT 1";
$resultado_usuario = $conexion->query($sql_usuario);
if ($resultado_usuario->num_rows === 0) {
    sendErrorResponse("El Administrador con CI '$admin_ci' no está registrado.");
}

$sql_usuario = "SELECT usuario_ci FROM usuario WHERE usuario_ci = '$tecnico_ci' LIMIT 1";
$resultado_usuario = $conexion->query($sql_usuario);
if ($resultado_usuario->num_rows === 0) {
    sendErrorResponse("El Técnico con CI '$tecnico_ci' no está registrado.");
}

$sql_insert = "INSERT INTO desincorporaciones (bien_id, admin_ci, tecnico_ci, desincorporacion_fecha, motivo, oculto_id)
               VALUES (?, ?, ?, ?, ?, 1)";
$stmt = $conexion->prepare($sql_insert);
$stmt->bind_param("issss", $bien_id, $admin_ci, $tecnico_ci, $fecha_completa, $motivo);

if ($stmt->execute()) {
    // Actualizar el estado del bien
    $sql_update_bien = "UPDATE bien SET estado_id = 4 WHERE bien_id = ?";
    $stmt_update = $conexion->prepare($sql_update_bien);
    $stmt_update->bind_param("i", $bien_id);
    
    if ($stmt_update->execute()) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Bien desincorporado correctamente.';
        header("Location: ../../php/dashboard.php?view=admin/desincorporacion");
        exit;
    } else {
        sendErrorResponse('Desincorporacion registrada, pero falló la actualización del bien.');
    }
} else {
    sendErrorResponse('Error al registrar la desincorporación en la base de datos.');
}

$stmt->close();
$conexion->close();
?>
