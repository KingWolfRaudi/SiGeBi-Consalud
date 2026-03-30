<?php
function insertarMarca($conexion, $datos) {
    $marca_nombre = mysqli_real_escape_string($conexion, $datos['marca_nombre']);

    $sql = "INSERT INTO marca (marca_nombre) VALUES ('$marca_nombre')";

    if (mysqli_query($conexion, $sql)) {
        return ['success' => true, 'message' => 'Marca registrada exitosamente.'];
    } else {
        return ['success' => false, 'message' => 'Error al registrar la Marca: ' . mysqli_error($conexion)];
    }
}
?>
