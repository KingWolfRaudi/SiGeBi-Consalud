<?php
if ($conexion) {
    $sql_modelos = "SELECT modelo_id, modelo_nombre FROM modelo WHERE oculto_id = 1 ORDER BY modelo_nombre ASC";
    $resultado_modelos = $conexion->query($sql_modelos);
    
    if ($resultado_modelos) {
        while ($fila = $resultado_modelos->fetch_assoc()) {
            $id = htmlspecialchars($fila['modelo_id']);
            $nombre = htmlspecialchars($fila['modelo_nombre']);
            
            $selected = (isset($modelo_seleccionado) && $modelo_seleccionado == $id) ? 'selected' : '';
            
            echo "<option value='$id' $selected>$nombre</option>";
        }
        $resultado_modelos->free();
    } else {
        echo "<option value=''>Error al cargar los modelos (consulta)</option>";
    }
} else {
    echo "<option value=''>Error al cargar modelos (conexión)</option>";
}
?>
