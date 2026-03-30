<?php
// Configurar headers ANTES de cualquier salida
header('Content-Type: application/json; charset=utf-8');

// Evitar mostrar errores de PHP en la respuesta
error_reporting(0);
ini_set('display_errors', 0);
 
include '../../database/conexion.php';
include '../../database/models/insert_bien.php';

// Función para enviar error y detener ejecución
function sendErrorResponse($message) {
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

// 1. Verificar Conexión
if (!$conexion) {
    sendErrorResponse('Error de conexión a la base de datos.');
}

// 2. Verificar la acción y el método
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (isset($_POST['action']) && $_POST['action'] !== 'insertar_bien')) {
    sendErrorResponse('Petición inválida. Acción o método incorrecto.');
}

$datos = $_POST;

// Manejo opcional de subida de archivo 'bien_acta'
$ruta_acta = '';
$directorio_subida = '../../files/actas/ingresos/';

if (!is_dir($directorio_subida)) {
    mkdir($directorio_subida, 0755, true);
}

if (isset($_FILES['bien_acta'])) {
    $archivo = $_FILES['bien_acta'];

    if ($archivo['error'] === UPLOAD_ERR_OK) {
        $nombre_base = basename($archivo['name']);
        $extension = strtolower(pathinfo($nombre_base, PATHINFO_EXTENSION));
        $nombre_unico = uniqid('acta_', true) . '.' . $extension;
        $ruta_destino = $directorio_subida . $nombre_unico;

        if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
            $ruta_acta = '../files/actas/ingresos/' . $nombre_unico;
        } else {
            sendErrorResponse('Error al mover el archivo acta al directorio.');
        }
    } else if ($archivo['error'] !== UPLOAD_ERR_NO_FILE) {
        sendErrorResponse('Error en la subida del archivo. Código: ' . $archivo['error']);
    }
}

// 4. Insertar en la Base de Datos
$resultado_insercion = insertarBien($conexion, $datos, $ruta_acta);

// 5. Devolver la respuesta final al cliente (AJAX)
echo json_encode($resultado_insercion);
mysqli_close($conexion);
exit;
?>
