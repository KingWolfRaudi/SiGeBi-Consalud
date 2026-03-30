<?php
global $conexion;

if ($conexion) {
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

    $query = "SELECT categoria_id, categoria_nombre, categoria_descripcion FROM categoria WHERE oculto_id != 2";

    if (!empty($busqueda)) {
        $busqueda_limpia = mysqli_real_escape_string($conexion, $busqueda);
        $query .= " AND (categoria_nombre LIKE '%$busqueda_limpia%' OR categoria_descripcion LIKE '%$busqueda_limpia%')";
    }

    $query .= " ORDER BY categoria_nombre";

    $result = mysqli_query($conexion, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="mdl-grid">';
        while ($categoria = mysqli_fetch_assoc($result)) {
            echo '<div class="mdl-cell mdl-cell--4-col mdl-cell--6-col-tablet mdl-cell--12-col-phone">';
            echo '<div class="mdl-card mdl-shadow--2dp">';
            echo '<div class="mdl-card__title">';
            echo '<h2 class="mdl-card__title-text">' . htmlspecialchars($categoria['categoria_nombre']) . '</h2>';
            echo '</div>';
            echo '<div class="mdl-card__supporting-text">';
            echo '<p><strong>Descripción:</strong> ' . htmlspecialchars($categoria['categoria_descripcion']) . '</p>';
            echo '</div>';
            echo '<div class="mdl-card__actions mdl-card--border">';
            echo '<a class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" href="#!" onclick="editarCategoria(' . $categoria['categoria_id'] . ')">Editar</a>';
            echo '<form method="POST" action="../php/controllers/registro_categoria.php" style="display:inline;">';
            echo '<input type="hidden" name="action" value="eliminar_categoria">';
            echo '<input type="hidden" name="categoria_id" value="' . $categoria['categoria_id'] . '">';
            echo '<button type="submit" class="mdl-button mdl-button--colored mdl-js-button mdl-js-ripple-effect" onclick="return confirm(\'¿Estás seguro de que deseas eliminar esta categoría?\')">Eliminar</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<p>No se encontraron categorías.</p>';
    }
} else {
    echo '<p>Error de conexión a la base de datos.</p>';
}
?>
