<?php
session_start();
include '../../database/conexion.php'; // Ajusta la ruta si es necesario

$sql = "UPDATE asignacion SET oculto_id = 2 WHERE asignacion_id = " . intval($_GET['id']);

if (mysqli_query($conexion, $sql)) {
    $_SESSION['alert_type'] = 'success';
    $_SESSION['alert_message'] = 'Asignación desincorporada correctamente.';
} else {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'Error al desincorporar la asignación: ' . mysqli_error($conexion);
}

header("Location: ../../php/dashboard.php?view=admin/lista_asignaciones");
exit;
?>
