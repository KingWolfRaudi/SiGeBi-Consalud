<?php
include '../conexion.php';

if (isset($_GET['id'])) {
    $sql = "UPDATE modelo SET oculto_id = 2 WHERE modelo_id = " . intval($_GET['id']);
    
    if ($conexion->query($sql)) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error al ocultar el modelo.";
    }
} else {
    echo "ID no proporcionado.";
}

$conexion->close();
?>
