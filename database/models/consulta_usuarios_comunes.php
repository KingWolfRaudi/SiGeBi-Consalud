<?php
$usuarios_comunes = [];
$error_consulta = null;

$filtro_ubicacion = isset($_GET['ubicacion']) ? $_GET['ubicacion'] : '';
$filtro_piso = isset($_GET['piso']) ? $_GET['piso'] : '';
$filtro_ci = isset($_GET['ci']) ? $_GET['ci'] : '';

if (isset($conexion) && $conexion) {
    $sql_usuarios_comunes = "SELECT
            u.usuario_id,
            u.usuario_ci,
            u.usuario_ci_nac,
            u.usuario_nombre,
            u.usuario_apellido,
            u.usuario_cargo,
            u.rol_id,
            u.departamento_id,
            d.ubicacion_nombre,
            d.ubicacion_piso,
            r.rol_nombre
        FROM
            usuario u
        INNER JOIN
            rol r ON u.rol_id = r.rol_id
        INNER JOIN
            ubicacion d ON u.departamento_id = d.ubicacion_id
        WHERE
            u.rol_id = 5";

    $where_clauses = [];
    if (!empty($filtro_ubicacion)) {
        $where_clauses[] = "d.ubicacion_nombre LIKE '%" . $conexion->real_escape_string($filtro_ubicacion) . "%'";
    }
    if (!empty($filtro_piso)) {
        $where_clauses[] = "d.ubicacion_piso LIKE '%" . $conexion->real_escape_string($filtro_piso) . "%'";
    }
    if (!empty($filtro_ci)) {
        $where_clauses[] = "u.usuario_ci LIKE '%" . $conexion->real_escape_string($filtro_ci) . "%'";
    }

    if (count($where_clauses) > 0) {
        $sql_usuarios_comunes .= " AND " . implode(' AND ', $where_clauses);
    }

    $sql_usuarios_comunes .= " ORDER BY u.usuario_nombre ASC";

    $resultado = $conexion->query($sql_usuarios_comunes);

    if ($resultado) {
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios_comunes[] = $fila;
        }
        $resultado->free();
    } else {
        $error_consulta = "Error al cargar usuarios comunes: " . $conexion->error;
    }
} else {
    $error_consulta = "ERROR: La conexión a la base de datos no está disponible.";
}
?>
