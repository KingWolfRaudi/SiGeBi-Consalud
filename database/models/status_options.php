<?php
$query = "SELECT status_id, status_nombre FROM status ORDER BY status_id";
$result = mysqli_query($conexion, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $selected = (isset($status_seleccionado) && $status_seleccionado == $row['status_id']) ? 'selected' : '';
        echo '<option value="' . $row['status_id'] . '" ' . $selected . '>' . htmlspecialchars($row['status_nombre']) . '</option>';
    }
} else {
    echo '<option value="">Error al cargar estados</option>';
}
?>
