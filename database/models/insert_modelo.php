<?php
function insertarModelo($conexion, $datos) {
    $modelo_nombre = mysqli_real_escape_string($conexion, $datos['modelo_nombre']);
    $marca_id = intval($datos['marca_id']);
    $tipo_id = intval($datos['tipo_id']);

    $sql = "INSERT INTO modelo (modelo_nombre, marca_id, tipo_id) VALUES ('$modelo_nombre', $marca_id, $tipo_id)";

    if (mysqli_query($conexion, $sql)) {
        return ['success' => true, 'message' => 'Modelo registrado exitosamente.'];
    } else {
        return ['success' => false, 'message' => 'Error al registrar el Modelo: ' . mysqli_error($conexion)];
    }
}
?>
