<?php
    $query = "SELECT categoria_id, categoria_nombre FROM categoria WHERE oculto_id != 2 ORDER BY categoria_nombre";
$result = mysqli_query($conexion, $query);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['categoria_id'] . '">' . htmlspecialchars($row['categoria_nombre']) . '</option>';
    }
} else {
    echo '<option value="" disabled>No hay categorías disponibles</option>';
}
?>
