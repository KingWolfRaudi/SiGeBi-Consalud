<?php
// Iniciar sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../../database/conexion.php';

// ... tus includes y apertura de sesión ...

function limpiarBienSerie($cadena) {
    return preg_replace('/[^A-Z0-9]/', '', strtoupper($cadena));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["bien_id"]);
    $nombre = mysqli_real_escape_string($conexion, $_POST["bien_nombre"]);
    $serial = mysqli_real_escape_string($conexion, $_POST["bien_serial"]);
    $descripcion = mysqli_real_escape_string($conexion, $_POST["bien_descripcion"]);
    $serie = limpiarBienSerie($_POST["bien_serie"]);  
    $marca = intval($_POST["marca_id"]);
    $modelo = intval($_POST["modelo_id"]);

    $sql = "UPDATE bien SET 
        bien_nombre='$nombre',
        bien_serial='$serial',
        bien_descripcion='$descripcion',
        bien_serie='$serie',
        marca_id=$marca,
        modelo_id=$modelo
        WHERE bien_id=$id LIMIT 1";

    if (mysqli_query($conexion, $sql)) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Bien actualizado correctamente.';
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al actualizar el bien: ' . mysqli_error($conexion);
    }

    header("Location: ../dashboard.php?view=supervisor/inventario");
    exit;
}
