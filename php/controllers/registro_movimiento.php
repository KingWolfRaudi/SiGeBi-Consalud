<?php
session_start();
include '../../database/conexion.php';

// Función para enviar error y detener ejecución
function sendErrorResponse($message) {
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

// Función para enviar éxito
function sendSuccessResponse($message) {
    echo json_encode(['success' => true, 'message' => $message]);
    exit;
}

// 1. Verificar Conexión
if (!$conexion) {
    sendErrorResponse('Error de conexión a la base de datos.');
}

// 2. Verificar la acción y el método
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['action'])) {
    sendErrorResponse('Petición inválida. Acción o método incorrecto.');
}

$action = $_POST['action'];

switch ($action) {
    case 'insertar_movimiento':
        // Insertar nuevo movimiento
        $bien_id = intval($_POST['bien_id']);
        $encargado_ci = intval($_POST['encargado_ci']);
        $supervisor_ci = intval($_POST['supervisor_ci']);
        $movimiento_fecha = $_POST['movimiento_fecha'];
        $usuario_ci = !empty($_POST['usuario_ci']) ? intval($_POST['usuario_ci']) : null;
        $movimiento_descripcion = mysqli_real_escape_string($conexion, $_POST['movimiento_descripcion']);

        // Verificar que el bien existe y no está desincorporado
        $check_bien = "SELECT estado_id FROM bien WHERE bien_id = $bien_id";
        $result_bien = mysqli_query($conexion, $check_bien);
        if (!$result_bien || mysqli_num_rows($result_bien) == 0) {
            sendErrorResponse('El bien seleccionado no existe.');
        }
        $bien = mysqli_fetch_assoc($result_bien);
        if ($bien['estado_id'] == 4) {
            sendErrorResponse('No se puede mover un bien desincorporado.');
        }

        // Verificar que el encargado es un técnico activo
        $check_encargado = "SELECT rol_id, status_id FROM usuario WHERE usuario_ci = $encargado_ci";
        $result_encargado = mysqli_query($conexion, $check_encargado);
        if (!$result_encargado || mysqli_num_rows($result_encargado) == 0) {
            sendErrorResponse('El técnico encargado no existe.');
        }
        $encargado = mysqli_fetch_assoc($result_encargado);
        if (!in_array($encargado['rol_id'], [2, 3]) || $encargado['status_id'] != 1) {
            sendErrorResponse('El técnico encargado no es válido o no está activo.');
        }

        // Verificar que el supervisor es un admin activo
        $check_supervisor = "SELECT rol_id, status_id FROM usuario WHERE usuario_ci = $supervisor_ci";
        $result_supervisor = mysqli_query($conexion, $check_supervisor);
        if (!$result_supervisor || mysqli_num_rows($result_supervisor) == 0) {
            sendErrorResponse('El supervisor no existe.');
        }
        $supervisor = mysqli_fetch_assoc($result_supervisor);
        if ($supervisor['rol_id'] != 1 || $supervisor['status_id'] != 1) {
            sendErrorResponse('El supervisor no es un administrador válido o no está activo.');
        }

        $sql = "INSERT INTO movimiento (supervisor_ci, bien_id, encargado_ci, usuario_ci, movimiento_fecha, movimiento_descripcion)
                VALUES ($supervisor_ci, $bien_id, $encargado_ci, " . ($usuario_ci ? $usuario_ci : 'NULL') . ", '$movimiento_fecha', '$movimiento_descripcion')";

        if ($conexion->query($sql) === TRUE) {
            sendSuccessResponse('Movimiento registrado exitosamente.');
        } else {
            sendErrorResponse('Error al registrar el movimiento: ' . $conexion->error);
        }
        break;

    default:
        sendErrorResponse('Acción no reconocida.');
        break;
}

mysqli_close($conexion);
exit;
?>
