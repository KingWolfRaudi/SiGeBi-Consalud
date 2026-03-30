<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in output

include '../database/conexion.php';

$marca_id = intval($_GET['marca_id']);
$tipo_id = intval($_GET['tipo_id']);

if (!$conexion) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$sql = "SELECT modelo_id, modelo_nombre FROM modelo WHERE marca_id = $marca_id AND tipo_id = $tipo_id ORDER BY modelo_nombre";
$result = mysqli_query($conexion, $sql);

if (!$result) {
    echo json_encode(['error' => 'Database query failed: ' . mysqli_error($conexion)]);
    exit;
}

$modelos = [];
while ($row = mysqli_fetch_assoc($result)) {
    $modelos[] = $row;
}

echo json_encode($modelos);
?>
