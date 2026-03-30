<?php
session_start();
include '../../database/conexion.php';
include '../../database/models/insert_marca.php';
include '../../database/models/insert_modelo.php';

// Función para enviar error y detener ejecución
function sendErrorResponse($message) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = $message;
    header('Location: ../../php/dashboard.php?view=supervisor/marcas_modelos');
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
    case 'insertar_marca':
        // Insertar nueva marca
        $resultado_insercion = insertarMarca($conexion, $_POST);

        // Redirigir con mensaje
        if ($resultado_insercion['success']) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = $resultado_insercion['message'];
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = $resultado_insercion['message'];
        }
        header('Location: ../../php/dashboard.php?view=supervisor/marcas_modelos');
        exit();
        break;

    case 'insertar_modelo':
        // Insertar nuevo modelo
        $resultado_insercion = insertarModelo($conexion, $_POST);

        // Redirigir con mensaje
        if ($resultado_insercion['success']) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = $resultado_insercion['message'];
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = $resultado_insercion['message'];
        }
        header('Location: ../../php/dashboard.php?view=supervisor/marcas_modelos');
        exit();
        break;

    case 'update_modelo':
        // Actualizar modelo
        $modelo_id = intval($_POST['modelo_id']);
        $modelo_nombre = mysqli_real_escape_string($conexion, $_POST['modelo_nombre']);
        $marca_id = intval($_POST['marca_id']);
        $tipo_id = intval($_POST['tipo_id']);

        $sql = "UPDATE modelo SET modelo_nombre = '$modelo_nombre', marca_id = $marca_id, tipo_id = $tipo_id WHERE modelo_id = $modelo_id";

        if (mysqli_query($conexion, $sql)) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = 'Modelo actualizado correctamente.';
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Error al actualizar el modelo: ' . mysqli_error($conexion);
        }
        header('Location: ../../php/dashboard.php?view=supervisor/marcas_modelos');
        exit();
        break;

    default:
        sendErrorResponse('Acción no reconocida.');
        break;
}

mysqli_close($conexion);
exit;
?>
