<?php
global $conexion;

if ($conexion) {
    $query = "SELECT tipo_id, tipo_nombre, categoria_id FROM tipo WHERE oculto_id != 2 ORDER BY tipo_nombre";
    $result = mysqli_query($conexion, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $selected = (isset($tipo_seleccionado) && $tipo_seleccionado == $row['tipo_id']) ? ' selected' : '';
            echo '<option value="' . htmlspecialchars($row['tipo_id']) . '"' . $selected . '>' . htmlspecialchars($row['tipo_nombre']) . '</option>';
        }
    }
}
?>
