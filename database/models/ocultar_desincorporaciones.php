<?php
session_start();
include '../../database/conexion.php'; // Ajusta la ruta si es necesario

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE desincorporaciones SET oculto_id = 2 WHERE desincorporacion_id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Desincorporación ocultada correctamente.';
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al ocultar la desincorporación: ' . $stmt->error;
    }

    $stmt->close();
} else {
    $_SESSION['alert_type'] = 'error';
    $_SESSION['alert_message'] = 'ID de desincorporación no proporcionado.';
}

header("Location: ../../php/dashboard.php?view=admin/lista_desincorporaciones");
exit;
?>
