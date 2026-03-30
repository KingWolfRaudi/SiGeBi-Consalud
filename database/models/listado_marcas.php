<?php
global $conexion;

if ($conexion) {
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

    $query = "SELECT marca_id, marca_nombre FROM marca";

    if (!empty($busqueda)) {
        $busqueda_limpia = mysqli_real_escape_string($conexion, $busqueda);
        $query .= " WHERE marca_nombre LIKE '%$busqueda_limpia%'";
    }

    $query .= " ORDER BY marca_nombre";

    $result = mysqli_query($conexion, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="mdl-grid">';
        while ($marca = mysqli_fetch_assoc($result)) {
            echo '<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">';
            echo '<div class="mdl-card mdl-shadow--2dp">';
            echo '<div class="mdl-card__title">';
            echo '<h1 class="mdl-card__title-text"><strong>' . htmlspecialchars($marca['marca_nombre']) . '</strong></h1>';
            echo '</div>';
            echo '<div class="mdl-card__supporting-text">';
            echo '<p><strong> Pulse abajo para ver los modelos que posee ' . htmlspecialchars($marca['marca_nombre']) . '</strong></p>';
            echo '</div>';
            echo '<div class="mdl-card__actions mdl-card--border">';
            echo '<a class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" href="../php/dashboard.php?view=supervisor/modelos&marca_id=' . $marca['marca_id'] . '">Ver Modelos</a>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>No se encontraron marcas.</p>';
    }
} else {
    echo '<p>Error de conexión a la base de datos.</p>';
}
?>
