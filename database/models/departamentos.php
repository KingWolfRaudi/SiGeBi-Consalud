<?php
if ($conexion) {

    $sql_ubicaciones = "SELECT ubicacion_id, ubicacion_nombre FROM ubicacion ORDER BY ubicacion_nombre ASC";

    if ($resultado_ubicaciones = $conexion->query($sql_ubicaciones)) {

        while ($fila = $resultado_ubicaciones->fetch_assoc()) {
            $id = htmlspecialchars($fila['ubicacion_id']);
            $nombre = htmlspecialchars($fila['ubicacion_nombre']);
            $selected = (isset($ubicacion_seleccionada) && $ubicacion_seleccionada == $id) ? 'selected' : '';
            echo "<option value=\"$id\" $selected>$nombre</option>\n";
        }

        $resultado_ubicaciones->free();
    } else {
        echo "<option value=\"\">Error al cargar los Departamentos (consulta)</option>\n";
    }
} else {
    echo "<option value=\"\">Error al cargar ubicaciones (conexión)</option>\n";
}
?>
