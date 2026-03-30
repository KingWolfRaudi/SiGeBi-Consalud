<?php
include '../conexion.php';

if (isset($_GET['id'])) {
    $sql = "UPDATE marca SET oculto_id = 2 WHERE marca_id = " . intval($_GET['id']);
    
    if ($conexion->query($sql)) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error al ocultar la marca.";
    }
} else {
    echo "ID no proporcionado.";
}

$conexion->close();
?>
