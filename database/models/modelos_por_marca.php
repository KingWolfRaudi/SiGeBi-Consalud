<?php
include '../conexion.php';

$marca_id = isset($_GET['marca_id']) ? intval($_GET['marca_id']) : 0;
$tipo_id = isset($_GET['tipo_id']) ? intval($_GET['tipo_id']) : 0;

if ($marca_id > 0) {
    // Primero mostrar modelo_id = 0 (N/P)
    echo '<option value="0">N/P</option>';

    // Luego mostrar los modelos de la marca seleccionada, filtrados por tipo si está seleccionado
    $sql = "SELECT modelo_id, modelo_nombre FROM modelo WHERE marca_id = ? AND oculto_id = 1";
    $params = [$marca_id];
    $types = "i";

    if ($tipo_id > 0) {
        $sql .= " AND tipo_id = ?";
        $params[] = $tipo_id;
        $types .= "i";
    }

    $sql .= " ORDER BY modelo_nombre ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<option value="' . htmlspecialchars($row["modelo_id"]) . '">' . htmlspecialchars($row["modelo_nombre"]) . '</option>';
        }
    }
} else {
    // Si no hay marca seleccionada, mostrar solo modelo_id = 0
    echo '<option value="0">N/P</option>';
}

$conexion->close();
?>
