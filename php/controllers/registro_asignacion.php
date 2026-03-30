<?php
session_start();
date_default_timezone_set('America/Caracas'); // Set timezone to UTC-4
include '../../database/conexion.php';

function sendErrorResponse($message) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = $message;
    header("Location: ../../php/dashboard.php?view=supervisor/asignacion_bien");
    exit;
}

// Verificar Conexión
if (!$conexion) {
    sendErrorResponse('Error de conexión a la base de datos.');
}

// 2. Verificar la acción y el método
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (isset($_POST['action']) && $_POST['action'] !== 'asignar_bien')) {
    sendErrorResponse('Petición inválida. Acción o método incorrecto.');
}

// Recibir y Limpiar Datos
$usuario_ci = isset($_POST['usuario_ci']) ? mysqli_real_escape_string($conexion, $_POST['usuario_ci']) : '';
$bien_series = isset($_POST['bien_series']) ? $_POST['bien_series'] : [];
$ubicacion_id = isset($_POST['ubicacion_id']) ? (int)$_POST['ubicacion_id'] : 0;
$asignacion_fecha = date("Y-m-d");
$fecha_completa = $asignacion_fecha . " " . date("H:i:s");
$cantidad_bienes = isset($_POST['cantidad_bienes']) ? (int)$_POST['cantidad_bienes'] : 0;

// Validación de Campos Mínima
if (empty($usuario_ci) || empty($bien_series) || $ubicacion_id <= 0 || empty($asignacion_fecha)) {
    sendErrorResponse('Faltan campos obligatorios (CI, Bienes seleccionados, Ubicación o Fecha de Asignación).');
}

// Verificar existencia de Usuario
$sql_usuario = "SELECT usuario_ci FROM usuario WHERE usuario_ci = '$usuario_ci' LIMIT 1";
$resultado_usuario = $conexion->query($sql_usuario);
if ($resultado_usuario->num_rows === 0) {
    sendErrorResponse("El Usuario con CI '$usuario_ci' no está registrado.");
}

// Verificar existencia de cada Bien y obtener IDs
$bien_ids = [];
foreach ($bien_series as $bien_serie) {
    $bien_serie_clean = mysqli_real_escape_string($conexion, $bien_serie);
    $sql_bien = "SELECT bien_id FROM bien WHERE bien_serie = '$bien_serie_clean' LIMIT 1";
    $resultado_bien = $conexion->query($sql_bien);
    if ($resultado_bien->num_rows === 0) {
        sendErrorResponse("El Bien con serie '$bien_serie' no está registrado.");
    }
    $bien_data = $resultado_bien->fetch_assoc();
    $bien_ids[] = $bien_data['bien_id'];
}



// Insertar en tabla 'asignacion' para cada bien
$success_count = 0;
foreach ($bien_ids as $bien_id) {
    $sql_insert = "INSERT INTO asignacion (bien_id, ubicacion_id, usuario_ci, asignacion_fecha, oculto_id)
                   VALUES (?, ?, ?, ?, 1)";
    $stmt = $conexion->prepare($sql_insert);
    $stmt->bind_param("iiss", $bien_id, $ubicacion_id, $usuario_ci, $fecha_completa);

    if ($stmt->execute()) {
        // Actualizar el estado del bien
        $sql_update_bien = "UPDATE bien SET usuario_ci = ?, ubicacion_id = ?, estado_id = 2 WHERE bien_id = ?";
        $stmt_update = $conexion->prepare($sql_update_bien);
        $stmt_update->bind_param("sii", $usuario_ci, $ubicacion_id, $bien_id);
        
        if ($stmt_update->execute()) {
            $success_count++;
        } else {
            sendErrorResponse('Asignación registrada para algunos bienes, pero falló la actualización de uno o más bienes.');
        }
    } else {
        sendErrorResponse('Error al registrar la asignación para uno o más bienes.');
    }
}

if ($success_count == count($bien_ids)) {
    $_SESSION['alert_type'] = 'success';
    $_SESSION['alert_message'] = 'Bienes asignados y actualizados correctamente.';
    header("Location: ../../php/dashboard.php?view=supervisor/asignacion_bien");
    exit;
} else {
    sendErrorResponse('Algunos bienes no pudieron ser asignados correctamente.');
}

$stmt->close();
$conexion->close();
?>
