<?php
include '../database/conexion.php';

header('Content-Type: application/json');

if (!isset($_GET['ubicacion_id']) || !is_numeric($_GET['ubicacion_id'])) {
    echo json_encode(['error' => 'Parámetro ubicacion_id inválido o ausente']);
    exit;
}

$ubicacion_id = (int)$_GET['ubicacion_id'];

// Consulta para obtener encargado y cargo de la ubicación
$query = "SELECT encargado_dependencia_ci, encargado_dependencia_cargo FROM ubicacion WHERE ubicacion_id = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param('i', $ubicacion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $encargado_ci = $row['encargado_dependencia_ci'];
    $cargo = $row['encargado_dependencia_cargo'];

    if ($encargado_ci) {
        $queryEncargado = "SELECT usuario_nombre, usuario_apellido FROM usuario WHERE usuario_ci = ?";
        $stmt2 = $conexion->prepare($queryEncargado);
        $stmt2->bind_param('s', $encargado_ci);
        $stmt2->execute();
        $result2 = $stmt2->get_result();

        if ($encargado = $result2->fetch_assoc()) {
            echo json_encode([
                'nombre' => $encargado['usuario_nombre'],
                'apellido' => $encargado['usuario_apellido'],
                'cargo' => $cargo
            ]);
            $stmt2->close();
            $stmt->close();
            exit;
        }
        $stmt2->close();
    }    
}

$stmt->close();
echo json_encode(['error' => 'No se encontró encargado para esta área']);
exit;
?>
