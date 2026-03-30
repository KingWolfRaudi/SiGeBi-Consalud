<?php

global $conexion;

if (!$conexion) {
    echo '<p class="full-width text-center" style="color: red;">Error: No se pudo conectar a la base de datos.</p>';
    return;
}

$categoria_id_filtro = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
$busqueda_texto = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

$where_clauses = [];

if ($categoria_id_filtro > 0) {
    $where_clauses[] = "b.categoria_id = " . $categoria_id_filtro;
}

// por texto (Serial o Nombre)
if (!empty($busqueda_texto)) {
    $busqueda_limpia = mysqli_real_escape_string($conexion, $busqueda_texto);
    
    $where_clauses[] = "(b.bien_serial LIKE '%$busqueda_limpia%' OR b.bien_nombre LIKE '%$busqueda_limpia%')";
}

$sql_where = '';
if (!empty($where_clauses)) {
    // unir si hay filtro
    $sql_where = ' AND ' . implode(' AND ', $where_clauses);
}

$query = "SELECT
        b.bien_id,
        b.bien_nombre,
        b.bien_serial,
        b.bien_serie,
        b.bien_descripcion,
        c.categoria_nombre,
        e.estado_nombre,
        u.usuario_nombre,
        ub.ubicacion_nombre
    FROM
        bien b
    JOIN
        categoria c ON b.categoria_id = c.categoria_id
    JOIN
        estado e ON b.estado_id = e.estado_id
    JOIN
        usuario u ON b.usuario_ci = u.usuario_ci
    JOIN
        ubicacion ub ON b.ubicacion_id = ub.ubicacion_id
    WHERE
        b.estado_id != 4" . $sql_where . "
    ORDER BY
        b.bien_nombre ASC
";

$result = mysqli_query($conexion, $query);

if (!$result) {
    echo '<p class="full-width text-center" style="color: red;">Error al ejecutar la consulta: ' . mysqli_error($conexion) . '</p>';
    return;
}

if (mysqli_num_rows($result) > 0) {
    
    while ($bien = mysqli_fetch_assoc($result)) {
?>
<div class="mdl-cell mdl-cell--4-col mdl-cell--8-col-tablet mdl-cell--4-col-phone product-card-container">
    <div class="mdl-card mdl-shadow--2dp full-width product-card">
        
        <div class="mdl-card__title">
            <img src="../assets/img/jdj_logo.jpg" alt="product" class="img-responsive">
        </div>
        
        <div class="mdl-card__supporting-text">
            <small>Categoría: <?php echo htmlspecialchars($bien['categoria_nombre']); ?></small><br>
            <small>Serial: <?php echo htmlspecialchars($bien['bien_serial']); ?></small><br>
            <small>Serie: <?php echo htmlspecialchars($bien['bien_serie']); ?></small><br>
            <small>Estado: <?php echo htmlspecialchars($bien['estado_nombre']); ?></small><br>
            <small>Caracteristicas: <?php echo htmlspecialchars($bien['bien_descripcion']); ?></small>

        </div>
        
        <div class="mdl-card__actions mdl-card--border mdl-cell--12-col text-center">
            <?php echo htmlspecialchars($bien['bien_nombre']); ?>
            
            <div class="mdl-card__actions mdl-card--border mdl-cell--14-col">

            <div class="mdl-cell--8-col"> 
            <a href="dashboard.php?view=supervisor/editar_bien&id=<?php echo $bien['bien_id']; ?>">
                <button
                    class="mdl-button mdl-button--icon mdl-js-button mdl-js-ripple-effect"
                    onclick="editarBien(<?php echo $bien['bien_id']; ?>)">
                    <i class="zmdi zmdi-edit"></i>
                </button>
            </a>
            </div>
            </div>
        </div>
    </div>
</div>
<?php
    }
} else {
    echo '
    <div class="full-width text-center" style="padding: 20px;">
        <i class="zmdi zmdi-alert-triangle zmdi-hc-5x" style="color: #FF5722;"></i>
        <h3 class="tittles">No se encontraron bienes con los filtros aplicados.</h3>
    </div>';
}

mysqli_free_result($result);
?>
