<?php
function eliminarCategoria($conexion, $categoria_id) {
    $categoria_id = intval($categoria_id);

    // Ocultar la categoría en lugar de eliminarla
    $sql = "UPDATE categoria SET oculto_id = 2 WHERE categoria_id = $categoria_id";

    if (mysqli_query($conexion, $sql)) {
        return ['success' => true, 'message' => 'Categoría ocultada exitosamente.'];
    } else {
        return ['success' => false, 'message' => 'Error al ocultar la Categoría: ' . mysqli_error($conexion)];
    }
}
?>
