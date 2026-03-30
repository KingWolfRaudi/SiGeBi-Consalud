<?php
include '../conexion.php';

$tipo_id = isset($_GET['tipo_id']) ? intval($_GET['tipo_id']) : 0;

if ($tipo_id > 0) {
    // Primero mostrar modelo_id = 0 (N/P)
    echo '<option value="0">N/P</option>';

    // Luego mostrar los modelos del tipo seleccionado
    $sql = "SELECT modelo_id, modelo_nombre FROM modelo WHERE tipo_id = ? AND oculto_id = 1 ORDER BY modelo_nombre ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $tipo_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<option value="' . htmlspecialchars($row["modelo_id"]) . '">' . htmlspecialchars($row["modelo_nombre"]) . '</option>';
        }
    }
} else {
    // Si no hay tipo seleccionado, mostrar solo modelo_id = 0
    echo '<option value="0">N/P</option>';
}

$conexion->close();
?>
