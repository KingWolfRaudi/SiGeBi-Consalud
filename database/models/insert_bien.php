<?php
// Limpiar serie (solo números y letras A-Z mayúsculas)
function limpiarSerie($serie) {
    $serie = strtoupper($serie);
    $serie = preg_replace('/[^A-Z0-9]/', '', $serie);
    return $serie;
}

function insertarBien($conexion, $datos, $ruta_acta) {
    $bien_nombre = mysqli_real_escape_string($conexion, $datos['bien_nombre']);
    $bien_serial = mysqli_real_escape_string($conexion, $datos['bien_serial']);
    $bien_descripcion = mysqli_real_escape_string($conexion, $datos['bien_descripcion']);
    $bien_serie = limpiarSerie($datos['bien_serie']);
    $bien_serie = mysqli_real_escape_string($conexion, $bien_serie);

    $marca_id = intval($datos['marca_id']);
    $modelo_id = intval($datos['modelo_id']);
    $categoria_id = intval($datos['categoria_id']);
    $tipo_id = intval($datos['tipo_id']);
    $ubicacion_id = intval($datos['ubicacion_id']);
    $estado_id = 1; // Disponible

    // Manejar fecha_add desde input datetime-local (formato: YYYY-MM-DDTHH:MM)
    if (!empty($datos['fecha_add'])) {
        $fecha_add = mysqli_real_escape_string($conexion, $datos['fecha_add'] . ':00'); // Agregar segundos
    } else {
        $fecha_add = 'NOW()'; // Usar timestamp actual si no se proporciona
    }

    $sql = "INSERT INTO bien (bien_nombre, bien_serial, bien_descripcion, bien_serie, marca_id, modelo_id, categoria_id, tipo_id, ubicacion_id, estado_id, fecha_add)
            VALUES ('$bien_nombre', '$bien_serial', '$bien_descripcion', '$bien_serie', $marca_id, $modelo_id, $categoria_id, $tipo_id, $ubicacion_id, $estado_id, " . ($fecha_add === 'NOW()' ? 'NOW()' : "'$fecha_add'") . ")";
    
    if (mysqli_query($conexion, $sql)) {
        return ['success' => true, 'message' => 'Bien registrado exitosamente.'];
    } else {
        return ['success' => false, 'message' => 'Error al registrar el Bien: ' . mysqli_error($conexion)];
    }
}
?>
