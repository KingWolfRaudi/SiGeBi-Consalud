<?php
global $conexion;

if ($conexion) {
    $query = "SELECT m.movimiento_id, m.movimiento_fecha, m.movimiento_descripcion,
                     b.bien_serial, b.bien_nombre,
                     e.usuario_nombre as encargado_nombre, e.usuario_apellido as encargado_apellido,
                     s.usuario_nombre as supervisor_nombre, s.usuario_apellido as supervisor_apellido,
                     u.usuario_nombre as usuario_nombre, u.usuario_apellido as usuario_apellido
              FROM movimiento m
              LEFT JOIN bien b ON m.bien_id = b.bien_id
              LEFT JOIN usuario e ON m.encargado_ci = e.usuario_ci
              LEFT JOIN usuario s ON m.supervisor_ci = s.usuario_ci
              LEFT JOIN usuario u ON m.usuario_ci = u.usuario_ci
              ORDER BY m.movimiento_fecha DESC";

    $result = mysqli_query($conexion, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="mdl-grid">';
        while ($movimiento = mysqli_fetch_assoc($result)) {
            echo '<div class="mdl-cell mdl-cell--12-col">';
            echo '<div class="mdl-card mdl-shadow--2dp">';
            echo '<div class="mdl-card__title">';
            echo '<h2 class="mdl-card__title-text">Movimiento del ' . date('d/m/Y H:i', strtotime($movimiento['movimiento_fecha'])) . '</h2>';
            echo '</div>';
            echo '<div class="mdl-card__supporting-text">';
            echo '<p><strong>Bien:</strong> ' . htmlspecialchars($movimiento['bien_serial'] . ' - ' . $movimiento['bien_nombre']) . '</p>';
            echo '<p><strong>Técnico Encargado:</strong> ' . htmlspecialchars($movimiento['encargado_nombre'] . ' ' . $movimiento['encargado_apellido']) . '</p>';
            echo '<p><strong>Supervisor:</strong> ' . htmlspecialchars($movimiento['supervisor_nombre'] . ' ' . $movimiento['supervisor_apellido']) . '</p>';
            if ($movimiento['usuario_nombre']) {
                echo '<p><strong>Usuario Asignado:</strong> ' . htmlspecialchars($movimiento['usuario_nombre'] . ' ' . $movimiento['usuario_apellido']) . '</p>';
            }
            echo '<p><strong>Descripción:</strong> ' . htmlspecialchars($movimiento['movimiento_descripcion']) . '</p>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>No se encontraron movimientos supervisados.</p>';
    }
} else {
    echo '<p>Error de conexión a la base de datos.</p>';
}
?>
