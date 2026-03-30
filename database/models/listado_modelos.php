<?php
global $conexion;

if ($conexion) {
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
    $tipo_filtro = isset($_GET['tipo_id']) ? intval($_GET['tipo_id']) : 0;
    $marca_id = isset($_GET['marca_id']) ? intval($_GET['marca_id']) : 0;

    $query = "SELECT m.modelo_id, m.modelo_nombre, ma.marca_nombre, t.tipo_nombre
              FROM modelo m
              JOIN marca ma ON m.marca_id = ma.marca_id
              JOIN tipo t ON m.tipo_id = t.tipo_id
              WHERE m.oculto_id = 1";

    if (!empty($busqueda)) {
        $busqueda_limpia = mysqli_real_escape_string($conexion, $busqueda);
        $query .= " AND (m.modelo_nombre LIKE '%$busqueda_limpia%' OR ma.marca_nombre LIKE '%$busqueda_limpia%' OR t.tipo_nombre LIKE '%$busqueda_limpia%')";
    }

    if ($tipo_filtro > 0) {
        $query .= " AND m.tipo_id = $tipo_filtro";
    }

    if ($marca_id >= 0) {
        $query .= " AND m.marca_id = $marca_id";
    }

    $query .= " ORDER BY t.tipo_nombre, m.modelo_nombre";

    $result = mysqli_query($conexion, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $current_tipo = '';
        while ($modelo = mysqli_fetch_assoc($result)) {
            if ($current_tipo != $modelo['tipo_nombre']) {
                if ($current_tipo != '') {
                    echo '</div>'; // Close previous group
                }
                $current_tipo = $modelo['tipo_nombre'];
                echo '<h3>' . htmlspecialchars($current_tipo) . '</h3>';
                echo '<div class="mdl-grid">';
            }
            echo '<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">';
            echo '<div class="mdl-card mdl-shadow--2dp">';
            echo '<div class="mdl-card__title">';
            echo '<h2 class="mdl-card__title-text">' . htmlspecialchars($modelo['modelo_nombre']) . '</h2>';
            echo '</div>';
            echo '<div class="mdl-card__supporting-text">';
            echo '<p><strong>Marca:</strong> ' . htmlspecialchars($modelo['marca_nombre']) . '</p>';
            echo '<p><strong>Tipo:</strong> ' . htmlspecialchars($modelo['tipo_nombre']) . '</p>';
            echo '</div>';
            echo '<div class="mdl-card__actions mdl-card--border">';
            echo '<a class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" href="../php/dashboard.php?view=supervisor/editar_modelo&id=' . $modelo['modelo_id'] . '">Editar</a>';
            echo '<a class="mdl-button mdl-button--accent mdl-js-button mdl-js-ripple-effect" href="../database/models/ocultar_modelos.php?id=' . $modelo['modelo_id'] . '" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este modelo?\')">Eliminar</a>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>'; // Close last group
    } else {
        echo '<p>No se encontraron modelos.</p>';
    }
} else {
    echo '<p>Error de conexión a la base de datos.</p>';
}
?>
