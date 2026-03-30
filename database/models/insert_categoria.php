<?php
function insertarCategoria($conexion, $datos) {
    $categoria_nombre = mysqli_real_escape_string($conexion, $datos['categoria_nombre']);
    $categoria_descripcion = mysqli_real_escape_string($conexion, $datos['categoria_descripcion']);

    $sql = "INSERT INTO categoria (categoria_nombre, categoria_descripcion) VALUES ('$categoria_nombre', '$categoria_descripcion')";

    if (mysqli_query($conexion, $sql)) {
        return ['success' => true, 'message' => 'Categoría registrada exitosamente.'];
    } else {
        return ['success' => false, 'message' => 'Error al registrar la Categoría: ' . mysqli_error($conexion)];
    }
}
?>
