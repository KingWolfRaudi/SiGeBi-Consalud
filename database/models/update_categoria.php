<?php
function actualizarCategoria($conexion, $datos) {
    $categoria_id = intval($datos['categoria_id']);
    $categoria_nombre = mysqli_real_escape_string($conexion, $datos['categoria_nombre']);
    $categoria_descripcion = mysqli_real_escape_string($conexion, $datos['categoria_descripcion']);

    $sql = "UPDATE categoria SET categoria_nombre = '$categoria_nombre', categoria_descripcion = '$categoria_descripcion' WHERE categoria_id = $categoria_id";

    if (mysqli_query($conexion, $sql)) {
        return ['success' => true, 'message' => 'Categoría actualizada exitosamente.'];
    } else {
        return ['success' => false, 'message' => 'Error al actualizar la Categoría: ' . mysqli_error($conexion)];
    }
}
?>
