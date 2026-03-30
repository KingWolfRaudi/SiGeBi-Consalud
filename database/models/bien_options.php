<?php
$query = "SELECT bien_id, bien_serial, bien_nombre FROM bien WHERE estado_id != 4 ORDER BY bien_serial";
$result = mysqli_query($conexion, $query);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['bien_id'] . '">' . htmlspecialchars($row['bien_serial'] . ' - ' . $row['bien_nombre']) . '</option>';
    }
} else {
    echo '<option value="" disabled>No hay bienes disponibles</option>';
}
?>
