<?php

if ($conexion) {

    $sql_roles = "SELECT rol_id, rol_nombre FROM rol WHERE rol_id NOT IN (0,5) ORDER BY rol_nombre ASC";

    if ($resultado_roles = $conexion->query($sql_roles)) {

        while ($fila = $resultado_roles->fetch_assoc()) {
            $id = htmlspecialchars($fila['rol_id']);
            $nombre = htmlspecialchars($fila['rol_nombre']);
            $selected = (isset($rol_seleccionado) && $rol_seleccionado == $id) ? 'selected' : '';
            echo "<option value=\"$id\" $selected>$nombre</option>\n";
        }

        $resultado_roles->free();
    } else {
        echo "<option value=\"\">Error al cargar los tipos de usuario (consulta)</option>\n";
    }
} else {
    echo "<option value=\"\">Error al cargar tipos de usuario (conexión)</option>\n";
}
?>
