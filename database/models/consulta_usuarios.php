<?php
$usuarios = [];
$error_consulta = null;

$filtro_rol = isset($_GET['rol']) ? $_GET['rol'] : '';
$filtro_ubicacion = isset($_GET['ubicacion']) ? $_GET['ubicacion'] : '';

if (isset($conexion) && $conexion) {
    $sql_usuarios = "SELECT
            u.usuario_id,
            u.usuario_ci,
            u.usuario_nombre,
            u.usuario_apellido,
            u.usuario_cargo,
            u.usuario_user,
            u.rol_id,
            u.departamento_id,
            d.ubicacion_nombre,
            r.rol_nombre
        FROM
            usuario u
        INNER JOIN
            rol r ON u.rol_id = r.rol_id
        INNER JOIN
            ubicacion d ON u.departamento_id = d.ubicacion_id
    ";

    $where_clauses = [];
    $where_clauses[] = "u.rol_id != 0";
    $where_clauses[] = "u.rol_id != 5";
    if (!empty($filtro_rol)) {
        $where_clauses[] = "r.rol_nombre = '" . $conexion->real_escape_string($filtro_rol) . "'";
    }
    if (!empty($filtro_ubicacion)) {
        $where_clauses[] = "d.ubicacion_nombre = '" . $conexion->real_escape_string($filtro_ubicacion) . "'";
    }

    if (count($where_clauses) > 0) {
        $sql_usuarios .= " WHERE " . implode(' AND ', $where_clauses);
    }

    $sql_usuarios .= " ORDER BY u.usuario_nombre ASC";

    $resultado = $conexion->query($sql_usuarios);

    if ($resultado) {
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
        $resultado->free();
    } else {
        $error_consulta = "Error al cargar usuarios: " . $conexion->error;
    }
} else {
    $error_consulta = "ERROR: La conexión a la base de datos no está disponible.";
}
?>
