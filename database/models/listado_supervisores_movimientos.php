<?php
global $conexion;

if ($conexion) {
    $query = "SELECT DISTINCT u.usuario_ci, u.usuario_nombre, u.usuario_apellido, COUNT(m.movimiento_id) as total_movimientos
              FROM usuario u
              LEFT JOIN movimiento m ON u.usuario_ci = m.supervisor_ci
              WHERE u.rol_id IN (1, 4) AND u.status_id = 1
              GROUP BY u.usuario_ci, u.usuario_nombre, u.usuario_apellido
              HAVING total_movimientos > 0
              ORDER BY u.usuario_nombre";

    $result = mysqli_query($conexion, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="mdl-grid">';
        while ($supervisor = mysqli_fetch_assoc($result)) {
            echo '<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">';
            echo '<div class="mdl-card mdl-shadow--2dp">';
            echo '<div class="mdl-card__title">';
            echo '<h2 class="mdl-card__title-text">' . htmlspecialchars($supervisor['usuario_nombre'] . ' ' . $supervisor['usuario_apellido']) . '</h2>';
            echo '</div>';
            echo '<div class="mdl-card__supporting-text">';
            echo '<p><strong>Total Movimientos Supervisados:</strong> ' . $supervisor['total_movimientos'] . '</p>';
            echo '</div>';
            echo '<div class="mdl-card__actions mdl-card--border">';
            echo '<a class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" href="#!" onclick="verMovimientosSupervisor(' . $supervisor['usuario_ci'] . ')">Ver Movimientos</a>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>No se encontraron supervisores con movimientos.</p>';
    }
} else {
    echo '<p>Error de conexión a la base de datos.</p>';
}
?>
