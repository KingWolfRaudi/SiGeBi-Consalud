<?php
global $conexion;
if (!$conexion) {
    echo '<p class="full-width text-center" style="color: red;">Error: No se pudo conectar a la base de datos.</p>';
    return;
}
$query = "SELECT
    u.usuario_nombre,
    u.usuario_apellido,
    d.ubicacion_nombre,
    a.asignacion_id,
    a.bien_id,
    b.bien_serie,
    b.bien_nombre,
    a.ubicacion_id,
    a.usuario_ci,
    a.asignacion_fecha
FROM asignacion a
LEFT JOIN bien b ON a.bien_id = b.bien_id
LEFT JOIN ubicacion d ON a.ubicacion_id = d.ubicacion_id
LEFT JOIN usuario u ON a.usuario_ci = u.usuario_ci
WHERE a.oculto_id <> 2 OR a.oculto_id IS NULL
ORDER BY a.asignacion_fecha DESC
";

$result = $conexion->query($query);

if ($result && $result->num_rows > 0) {
?>

<table class="mdl-data-table mdl-js-data-table mdl-shadow--2dp full-width">
    <thead>
        <tr class="bg-primary">
            <th class="mdl-data-table__cell--non-numeric">#</th>
            <th class="mdl-data-table__cell--non-numeric">Usuario CI</th>
            <th class="mdl-data-table__cell--non-numeric">Nombre Usuario</th>
            <th class="mdl-data-table__cell--non-numeric">Bien Serie</th>
            <th class="mdl-data-table__cell--non-numeric">Bien Nombre</th>
            <th class="mdl-data-table__cell--non-numeric">Ubicación</th>
            <th class="mdl-data-table__cell--non-numeric">Fecha de Asignación</th>
            <th class="mdl-data-table--non-numeric"></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td class='mdl-data-table__cell--non-numeric'>{$i}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['usuario_ci']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['usuario_nombre']} {$row['usuario_apellido']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['bien_serie']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['bien_nombre']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['ubicacion_nombre']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['asignacion_fecha']}</td>
                <td>
                <a href='../database/models/ocultar_asignaciones.php?id=" . $row['asignacion_id'] . "'> Eliminar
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
        <h3 class="tittles">No se encontraron asignaciones.</h3>
    </div>';
}

if ($result) {
    $result->close();
}
?>
