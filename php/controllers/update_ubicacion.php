<?php
session_start();
include '../../database/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubicacion_id'])) {
    $ubicacion_id = intval($_POST['ubicacion_id']);
    $ubicacion_nombre = mysqli_real_escape_string($conexion, $_POST['ubicacion_nombre']);
    $ubicacion_piso = intval($_POST['ubicacion_piso']);
    $ubicacion_descripcion = mysqli_real_escape_string($conexion, $_POST['ubicacion_descripcion']);
    $encargado_dependencia_ci = intval($_POST['encargado_dependencia_ci']);
    $encargado_dependencia_cargo = mysqli_real_escape_string($conexion, $_POST['encargado_dependencia_cargo']);

    $sql = "UPDATE ubicacion SET ubicacion_nombre = ?, ubicacion_piso = ?, ubicacion_descripcion = ?, encargado_dependencia_ci = ?, encargado_dependencia_cargo = ? WHERE ubicacion_id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sisssi", $ubicacion_nombre, $ubicacion_piso, $ubicacion_descripcion, $encargado_dependencia_ci, $encargado_dependencia_cargo, $ubicacion_id);

    if ($stmt->execute()) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Ubicación actualizada correctamente.';

    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al actualizar la ubicación: ' . mysqli_error($conexion);
    }
    header("Location: ../dashboard.php?view=admin/ubicaciones#ListaUbicaciones");
    exit;
}
?>
