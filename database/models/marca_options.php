<?php
if ($conexion) {
    $sql_marcas = "SELECT marca_id, marca_nombre FROM marca ORDER BY marca_nombre ASC";
    $resultado_marcas = $conexion->query($sql_marcas);
    
    if ($resultado_marcas) {
        while ($fila = $resultado_marcas->fetch_assoc()) {
            $id = htmlspecialchars($fila['marca_id']);
            $nombre = htmlspecialchars($fila['marca_nombre']);
            
            $selected = (isset($marca_seleccionada) && $marca_seleccionada == $id) ? 'selected' : '';
            
            echo "<option value='$id' $selected>$nombre</option>";
        }
        $resultado_marcas->free();
    } else {
        echo "<option value=''>Error al cargar las marcas (consulta)</option>";
    }
} else {
    echo "<option value=''>Error al cargar marcas (conexión)</option>";
}
?>
