<?php
global $conexion;

// Obtener pisos únicos para el filtro
$query_pisos = "SELECT DISTINCT ubicacion_piso FROM ubicacion WHERE ubicacion_id != 0 ORDER BY ubicacion_piso ASC";
$result_pisos = $conexion->query($query_pisos);
$pisos = [];
if ($result_pisos) {
    while ($row = $result_pisos->fetch_assoc()) {
        $pisos[] = $row['ubicacion_piso'];
    }
    $result_pisos->free();
}

// Consulta base
$query_base = "SELECT ubicacion_id, ubicacion_nombre, ubicacion_piso, ubicacion_descripcion, encargado_dependencia_ci, encargado_dependencia_cargo FROM ubicacion WHERE ubicacion_id != 0";

// Agregar filtro por piso si se proporciona
$piso_filtro = isset($_GET['piso']) ? intval($_GET['piso']) : null;
if ($piso_filtro !== null) {
    $query_base .= " AND ubicacion_piso = $piso_filtro";
}

$query_base .= " ORDER BY ubicacion_piso ASC";

$result = $conexion->query($query_base);

$ubicaciones = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $ubicaciones[] = $row;
    }
    $result->free();
} else {
    $error_consulta = "Error al consultar ubicaciones: " . $conexion->error;
}
?>
