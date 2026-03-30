<?php
global $conexion;

if ($conexion) {
    $categoria_id = isset($_GET['categoria_id']) ? intval($_GET['categoria_id']) : null;

    $query = "SELECT t.tipo_id, t.tipo_nombre, t.tipo_descripcion, c.categoria_nombre
              FROM tipo t
              LEFT JOIN categoria c ON t.categoria_id = c.categoria_id
              WHERE t.oculto_id != 2";

    if ($categoria_id) {
        $query .= " AND t.categoria_id = $categoria_id";
    }

    $query .= " ORDER BY c.categoria_nombre, t.tipo_nombre";

    $result = mysqli_query($conexion, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="mdl-grid">';
        while ($tipo = mysqli_fetch_assoc($result)) {
            echo '<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">';
            echo '<div class="mdl-card mdl-shadow--2dp">';
            echo '<div class="mdl-card__title">';
            echo '<h2 class="mdl-card__title-text">' . htmlspecialchars($tipo['tipo_nombre']) . '</h2>';
            echo '</div>';
            echo '<div class="mdl-card__supporting-text">';
            echo '<p><strong>Categoría:</strong> ' . htmlspecialchars($tipo['categoria_nombre']) . '</p>';
            echo '<p><strong>Descripción:</strong> ' . htmlspecialchars($tipo['tipo_descripcion']) . '</p>';
            echo '</div>';
            echo '<div class="mdl-card__actions mdl-card--border">';
            echo '<a class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" href="#!" onclick="editarTipo(' . $tipo['tipo_id'] . ')">Editar</a>';
            echo '<form method="POST" action="../php/controllers/registro_tipo.php" style="display:inline;">';
            echo '<input type="hidden" name="action" value="eliminar_tipo">';
            echo '<input type="hidden" name="tipo_id" value="' . $tipo['tipo_id'] . '">';
            echo '<button type="submit" class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" onclick="return confirm(\'¿Estás seguro de que deseas eliminar este tipo?\')">Eliminar</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>No se encontraron tipos de bienes.</p>';
    }
} else {
    echo '<p>Error de conexión a la base de datos.</p>';
}
?>
