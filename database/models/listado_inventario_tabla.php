<?php

global $conexion;

if (!$conexion) {
    echo '<p class="full-width text-center" style="color: red;">Error: No se pudo conectar a la base de datos.</p>';
    return;
}

$where_conditions = ["b.estado_id <> 4"];

$estado_ids = [];
if (isset($_GET['disponibles'])) {
    $estado_ids[] = 1;
}
if (isset($_GET['asignados'])) {
    $estado_ids[] = 2;
}
if (!empty($estado_ids)) {
    $where_conditions = ["b.estado_id IN (" . implode(',', $estado_ids) . ")"];
}

if (isset($_GET['serie']) && !empty(trim($_GET['serie']))) {
    $serie = mysqli_real_escape_string($conexion, trim($_GET['serie']));
    $where_conditions[] = "b.bien_serie LIKE '%$serie%'";
}

$where_clause = implode(' AND ', $where_conditions);

$query = "SELECT
    b.bien_id,
    b.bien_serial,
    b.bien_nombre,
    b.bien_descripcion,
    cat.categoria_nombre,
    est.estado_nombre,
    u.ubicacion_nombre,
    m.marca_nombre,
    b.bien_serie,
    b.fecha_add
FROM
    bien b
LEFT JOIN
    categoria cat ON b.categoria_id = cat.categoria_id
LEFT JOIN
    estado est ON b.estado_id = est.estado_id
LEFT JOIN
    ubicacion u ON b.ubicacion_id = u.ubicacion_id
LEFT JOIN
    marca m ON b.marca_id = m.marca_id
WHERE
    $where_clause
ORDER BY
    b.bien_id DESC";

$result = mysqli_query($conexion, $query);

if ($result && mysqli_num_rows($result) > 0) {
    ?>
    <div class="full-width table-responsive">
        <table class="mdl-data-table mdl-js-data-table mdl-shadow--2dp full-width">
            <thead>
                <tr class="bg-primary">
                    <th class="mdl-data-table__cell--non-numeric">N°</th>
                    <th class="mdl-data-table__cell--non-numeric">Serial</th>
                    <th class="mdl-data-table__cell--non-numeric">Nombre</th>
                    <th class="mdl-data-table__cell--non-numeric">Serie</th>
                    <th class="mdl-data-table__cell--non-numeric">Categoría</th>
                    <th class="mdl-data-table__cell--non-numeric">Marca</th>
                    <th class="mdl-data-table__cell--non-numeric">Ubicación</th>
                    <th class="mdl-data-table__cell--non-numeric">Estado</th>
                    <th class="mdl-data-table__cell--non-numeric">Fecha de Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $contador = 1; ?>
                <?php while ($bien = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo $contador++; ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['bien_serial']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['bien_nombre']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['bien_serie']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['categoria_nombre']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['marca_nombre']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['ubicacion_nombre']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['estado_nombre']); ?></td>
                    <td class="mdl-data-table__cell--non-numeric"><?php echo htmlspecialchars($bien['fecha_add']); ?></td>
                    <td>

                    <a href="dashboard.php?view=supervisor/detalles_bien&id=<?php echo $bien['bien_id']; ?>">
                        <button
                            class="mdl-button mdl-button--icon mdl-js-button mdl-js-ripple-effect"
                            title="Ver Detalles">
                            <i class="zmdi zmdi-more"></i>
                        </button>
                    </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
} else {
    echo '
    <div class="full-width text-center" style="padding: 20px;">
        <i class="zmdi zmdi-alert-triangle zmdi-hc-5x" style="color: #FF5722;"></i>
        <h3 class="tittles">No se encontraron bienes con los filtros aplicados.</h3>
    </div>';
}

if ($result) {
    mysqli_free_result($result);
}
?>
