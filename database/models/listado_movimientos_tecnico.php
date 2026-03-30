<?php
global $conexion;

$encargado_ci = isset($_GET['encargado_ci']) ? intval($_GET['encargado_ci']) : 0;

if ($conexion && $encargado_ci > 0) {
    // Obtener nombre del técnico
    $query_tecnico = "SELECT usuario_nombre, usuario_apellido FROM usuario WHERE usuario_ci = $encargado_ci";
    $result_tecnico = mysqli_query($conexion, $query_tecnico);
    if ($result_tecnico && mysqli_num_rows($result_tecnico) > 0) {
        $tecnico = mysqli_fetch_assoc($result_tecnico);
        echo '<h3>Movimientos realizados por ' . htmlspecialchars($tecnico['usuario_nombre'] . ' ' . $tecnico['usuario_apellido']) . '</h3><br>';
    }

    $query = "SELECT m.movimiento_id, m.movimiento_fecha, m.movimiento_descripcion,
                     b.bien_serial, b.bien_nombre,
                     s.usuario_nombre as supervisor_nombre, s.usuario_apellido as supervisor_apellido,
                     u.usuario_nombre as usuario_nombre, u.usuario_apellido as usuario_apellido
              FROM movimiento m
              LEFT JOIN bien b ON m.bien_id = b.bien_id
              LEFT JOIN usuario s ON m.supervisor_ci = s.usuario_ci
              LEFT JOIN usuario u ON m.usuario_ci = u.usuario_ci
              WHERE m.encargado_ci = $encargado_ci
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
        echo '<p>Este técnico no tiene movimientos registrados.</p>';
    }
} else {
    echo '<p>Error: Técnico no especificado.</p>';
}
?>
