<?php
global $conexion;
if (!$conexion) {
    echo '<p class="full-width text-center" style="color: red;">Error: No se pudo conectar a la base de datos.</p>';
    return;
}
$query = "SELECT
    d.desincorporacion_id,
    d.bien_id,
    d.admin_ci,
    d.tecnico_ci,
    d.desincorporacion_fecha,
    d.motivo,
    b.bien_serie,
    b.bien_nombre,
    ub.ubicacion_nombre,
    ua.usuario_nombre AS admin_nombre,
    ua.usuario_apellido AS admin_apellido,
    ut.usuario_nombre AS tecnico_nombre,
    ut.usuario_apellido AS tecnico_apellido
FROM desincorporaciones d
LEFT JOIN bien b ON d.bien_id = b.bien_id
LEFT JOIN ubicacion ub ON b.ubicacion_id = ub.ubicacion_id
LEFT JOIN usuario ua ON d.admin_ci = ua.usuario_ci
LEFT JOIN usuario ut ON d.tecnico_ci = ut.usuario_ci
WHERE d.oculto_id <> 2 OR d.oculto_id IS NULL
ORDER BY d.desincorporacion_fecha DESC";

$result = $conexion->query($query);

if ($result && $result->num_rows > 0) {
?>

<table class="mdl-data-table mdl-js-data-table mdl-shadow--2dp full-width">
    <thead>
        <tr class="bg-primary">
            <th class="mdl-data-table__cell--non-numeric">#</th>
            <th class="mdl-data-table__cell--non-numeric">Admin CI</th>
            <th class="mdl-data-table__cell--non-numeric">Nombre Admin</th>
            <th class="mdl-data-table__cell--non-numeric">Tecnico CI</th>
            <th class="mdl-data-table__cell--non-numeric">Nombre Tecnico</th>
            <th class="mdl-data-table__cell--non-numeric">Bien Serie</th>
            <th class="mdl-data-table__cell--non-numeric">Bien Nombre</th>
            <th class="mdl-data-table__cell--non-numeric">Ubicación</th>
            <th class="mdl-data-table__cell--non-numeric">Fecha Desincorporación</th>
            <th class="mdl-data-table__cell--non-numeric">Motivo</th>
            <th class="mdl-data-table__cell--non-numeric"></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td class='mdl-data-table__cell--non-numeric'>{$i}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['admin_ci']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['admin_nombre']} {$row['admin_apellido']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['tecnico_ci']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['tecnico_nombre']} {$row['tecnico_apellido']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['bien_serie']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['bien_nombre']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['ubicacion_nombre']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['desincorporacion_fecha']}</td>
                <td class='mdl-data-table__cell--non-numeric'>
                    <a href='../php/dashboard.php?view=admin/ver_motivo&id=" . $row['desincorporacion_id'] . "'>
                        <button
                            class='mdl-button mdl-button--icon mdl-js-button mdl-js-ripple-effect'
                            title='Ver Motivo'>
                            <i class='zmdi zmdi-eye'></i>
                        </button>
                    </a>
                </td>
                <td>
                <a href='../database/models/ocultar_desincorporaciones.php?id=" . $row['desincorporacion_id'] . "'> Eliminar
                </a>
                </td>
            </tr>";
            $i++;
        }
        ?>
    </tbody>
</table>
<?php
} else {
    echo '
    <div class="full-width text-center" style="padding: 20px;">
        <i class="zmdi zmdi-alert-triangle zmdi-hc-5x" style="color: #FF5722;"></i>
        <h3 class="tittles">No se encontraron desincorporaciones.</h3>
    </div>';
}

if ($result) {
    $result->close();
}
?>
