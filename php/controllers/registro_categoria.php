<?php
session_start();
include '../../database/conexion.php';
include '../../database/models/insert_categoria.php';
include '../../database/models/update_categoria.php';
include '../../database/models/delete_categoria.php';

// Función para enviar error y detener ejecución
function sendErrorResponse($message) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = $message;
    header('Location: ../../php/dashboard.php?view=supervisor/categorias');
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
    case 'insertar_categoria':
        // Insertar nueva categoria
        $resultado_insercion = insertarCategoria($conexion, $_POST);

        // Redirigir con mensaje
        if ($resultado_insercion['success']) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = $resultado_insercion['message'];
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = $resultado_insercion['message'];
        }
        header('Location: ../../php/dashboard.php?view=supervisor/categorias');
        exit();
        break;

    case 'actualizar_categoria':
        // Actualizar categoria existente
        $resultado_actualizacion = actualizarCategoria($conexion, $_POST);

        // Redirigir con mensaje
        if ($resultado_actualizacion['success']) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = $resultado_actualizacion['message'];
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = $resultado_actualizacion['message'];
        }
        header('Location: ../../php/dashboard.php?view=supervisor/categorias');
        exit();
        break;

    case 'eliminar_categoria':
        // Eliminar categoria
        $categoria_id = intval($_POST['categoria_id']);
        $resultado_eliminacion = eliminarCategoria($conexion, $categoria_id);

        // Redirigir con mensaje
        if ($resultado_eliminacion['success']) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = $resultado_eliminacion['message'];
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = $resultado_eliminacion['message'];
        }
        header('Location: ../../php/dashboard.php?view=supervisor/categorias');
        exit();
        break;

    default:
        sendErrorResponse('Acción no reconocida.');
        break;
}

mysqli_close($conexion);
exit;
?>
