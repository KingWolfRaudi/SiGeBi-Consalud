<?php
session_start();
include '../../database/conexion.php';

// Función para enviar error y detener ejecución
function sendErrorResponse($message) {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = $message;
    header('Location: ../../php/dashboard.php?view=supervisor/tipos');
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
    case 'insertar_tipo':
        // Insertar nuevo tipo
        $tipo_nombre = mysqli_real_escape_string($conexion, $_POST['tipo_nombre']);
        $categoria_id = intval($_POST['categoria_id']);
        $tipo_descripcion = mysqli_real_escape_string($conexion, $_POST['tipo_descripcion']);

        $sql = "INSERT INTO tipo (tipo_nombre, categoria_id, tipo_descripcion) VALUES ('$tipo_nombre', $categoria_id, '$tipo_descripcion')";

        if ($conexion->query($sql) === TRUE) {
            $_SESSION['success_message'] = "Tipo '{$tipo_nombre}' registrado exitosamente.";
            header('Location: ../../php/dashboard.php?view=supervisor/tipos');
            exit();
        } else {
            $_SESSION['error_message'] = "Error al registrar el Tipo: " . $conexion->error;
            header('Location: ../../php/dashboard.php?view=supervisor/tipos');
            exit();
        }
        break;

    case 'actualizar_tipo':
        // Actualizar tipo existente
        $tipo_id = intval($_POST['tipo_id']);
        $tipo_nombre = mysqli_real_escape_string($conexion, $_POST['tipo_nombre']);
        $categoria_id = intval($_POST['categoria_id']);
        $tipo_descripcion = mysqli_real_escape_string($conexion, $_POST['tipo_descripcion']);

        $sql = "UPDATE tipo SET tipo_nombre = '$tipo_nombre', categoria_id = $categoria_id, tipo_descripcion = '$tipo_descripcion' WHERE tipo_id = $tipo_id";

        if ($conexion->query($sql) === TRUE) {
            $_SESSION['success_message'] = "Tipo '{$tipo_nombre}' actualizado exitosamente.";
            header('Location: ../../php/dashboard.php?view=supervisor/tipos');
            exit();
        } else {
            $_SESSION['error_message'] = "Error al actualizar el tipo: " . $conexion->error;
            header('Location: ../../php/dashboard.php?view=supervisor/tipos');
            exit();
        }
        break;

    case 'eliminar_tipo':
        // Ocultar tipo en lugar de eliminar
        $tipo_id = intval($_POST['tipo_id']);

        $sql = "UPDATE tipo SET oculto_id = 2 WHERE tipo_id = $tipo_id";

        if ($conexion->query($sql) === TRUE) {
            $_SESSION['success_message'] = 'Tipo ocultado exitosamente.';
            header('Location: ../../php/dashboard.php?view=supervisor/tipos');
            exit();
        } else {
            $_SESSION['error_message'] = 'Error al ocultar el Tipo: ' . $conexion->error;
            header('Location: ../../php/dashboard.php?view=supervisor/tipos');
            exit();
        }
        break;

    default:
        sendErrorResponse('Acción no reconocida.');
        break;
}

mysqli_close($conexion);
exit;
?>
