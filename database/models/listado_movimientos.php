<?php
global $conexion;
if (!$conexion) {
    echo '<p class="full-width text-center" style="color: red;">Error: No se pudo conectar a la base de datos.</p>';
    return;
}
$query = "SELECT
    m.movimiento_id,
    m.movimiento_fecha,
    m.movimiento_descripcion,
    b.bien_serie,
    b.bien_nombre,
    e.usuario_nombre as encargado_nombre,
    e.usuario_apellido as encargado_apellido,
    s.usuario_nombre as supervisor_nombre,
    s.usuario_apellido as supervisor_apellido,
    u.usuario_nombre as usuario_nombre,
    u.usuario_apellido as usuario_apellido
FROM movimiento m
LEFT JOIN bien b ON m.bien_id = b.bien_id
LEFT JOIN usuario e ON m.encargado_ci = e.usuario_ci
LEFT JOIN usuario s ON m.supervisor_ci = s.usuario_ci
LEFT JOIN usuario u ON m.usuario_ci = u.usuario_ci
ORDER BY m.movimiento_fecha DESC
";

$result = $conexion->query($query);

if ($result && $result->num_rows > 0) {
?>

<table class="mdl-data-table mdl-js-data-table mdl-shadow--2dp full-width">
    <thead>
        <tr class="bg-primary">
            <th class="mdl-data-table__cell--non-numeric">#</th>
            <th class="mdl-data-table__cell--non-numeric">Fecha Movimiento</th>
            <th class="mdl-data-table__cell--non-numeric">Bien Serie</th>
            <th class="mdl-data-table__cell--non-numeric">Bien Nombre</th>
            <th class="mdl-data-table__cell--non-numeric">Técnico Encargado</th>
            <th class="mdl-data-table__cell--non-numeric">Supervisor</th>
            <th class="mdl-data-table__cell--non-numeric">Usuario Asignado</th>
            <th class="mdl-data-table__cell--non-numeric">Descripción</th>
            <th class="mdl-data-table--non-numeric">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            $usuario_asignado = $row['usuario_nombre'] ? $row['usuario_nombre'] . ' ' . $row['usuario_apellido'] : 'N/A';
            echo "<tr>
                <td class='mdl-data-table__cell--non-numeric'>{$i}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['movimiento_fecha']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['bien_serie']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['bien_nombre']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['encargado_nombre']} {$row['encargado_apellido']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['supervisor_nombre']} {$row['supervisor_apellido']}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$usuario_asignado}</td>
                <td class='mdl-data-table__cell--non-numeric'>{$row['movimiento_descripcion']}</td>
                <td>
                <a href='../php/dashboard.php?view=tecnicos/editar_movimiento&id={$row['movimiento_id']}'>
                    <button
                        class='mdl-button mdl-button--icon mdl-js-button mdl-js-ripple-effect'
                        title='Editar Movimiento'>
                        <i class='zmdi zmdi-edit'></i>
                    </button>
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
        <h3 class="tittles">No se encontraron movimientos.</h3>
    </div>';
}

if ($result) {
    $result->close();
}
?>
