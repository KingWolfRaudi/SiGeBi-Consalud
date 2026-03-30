<?php
$query = "SELECT usuario_ci, usuario_nombre, usuario_apellido FROM usuario WHERE rol_id IN (1, 4) AND status_id = 1 ORDER BY usuario_nombre";
$result = mysqli_query($conexion, $query);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['usuario_ci'] . '">' . htmlspecialchars($row['usuario_nombre'] . ' ' . $row['usuario_apellido']) . '</option>';
    }
} else {
    echo '<option value="" disabled>No hay supervisores disponibles</option>';
}
?>
