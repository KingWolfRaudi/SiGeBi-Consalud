<?php
include '../conexion.php';

$categoria_id = isset($_GET['categoria_id']) ? intval($_GET['categoria_id']) : 0;

if ($categoria_id > 0) {
    // Primero mostrar N/P (tipo_id = 0)
    $sql_np = "SELECT tipo_id, tipo_nombre FROM tipo WHERE tipo_id = 0 AND oculto_id = 1";
    $result_np = $conexion->query($sql_np);
    if ($result_np && $result_np->num_rows > 0) {
        $row = $result_np->fetch_assoc();
        echo '<option value="' . htmlspecialchars($row["tipo_id"]) . '">' . htmlspecialchars($row["tipo_nombre"]) . '</option>';
    }

    // Luego mostrar los tipos de la categoría seleccionada
    $sql = "SELECT tipo_id, tipo_nombre FROM tipo WHERE categoria_id = ? AND oculto_id = 1 AND tipo_id != 0 ORDER BY tipo_nombre ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $categoria_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<option value="' . htmlspecialchars($row["tipo_id"]) . '">' . htmlspecialchars($row["tipo_nombre"]) . '</option>';
        }
    }
} else {
    // Si no hay categoría seleccionada, mostrar solo N/P
    $sql_np = "SELECT tipo_id, tipo_nombre FROM tipo WHERE tipo_id = 0 AND oculto_id = 1";
    $result_np = $conexion->query($sql_np);
    if ($result_np && $result_np->num_rows > 0) {
        $row = $result_np->fetch_assoc();
        echo '<option value="' . htmlspecialchars($row["tipo_id"]) . '">' . htmlspecialchars($row["tipo_nombre"]) . '</option>';
    }
}

$conexion->close();
?>
