<?php
include '../../database/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'crear_ubicacion') {
    $ubicacion_nombre = mysqli_real_escape_string($conexion, $_POST['ubicacion_nombre']);
    $ubicacion_piso = intval($_POST['ubicacion_piso']);
    $ubicacion_descripcion = mysqli_real_escape_string($conexion, $_POST['ubicacion_descripcion']);
    $encargado_dependencia_ci = intval($_POST['encargado_dependencia_ci']);
    $encargado_dependencia_cargo = mysqli_real_escape_string($conexion, $_POST['encargado_dependencia_cargo']);

    $sql = "INSERT INTO ubicacion (ubicacion_nombre, ubicacion_piso, ubicacion_descripcion, encargado_dependencia_ci, encargado_dependencia_cargo) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sisss", $ubicacion_nombre, $ubicacion_piso, $ubicacion_descripcion, $encargado_dependencia_ci, $encargado_dependencia_cargo);

    if ($stmt->execute()) {
         $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Bien actualizado correctamente.';
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al actualizar el bien: ' . mysqli_error($conexion);
    }
}
?>
