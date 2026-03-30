<?php
include 'conexion.php';

$sql = "ALTER TABLE marca ADD COLUMN oculto_id int(1) NOT NULL DEFAULT 1";

if ($conexion->query($sql)) {
    echo "Columna oculto_id agregada a la tabla marca exitosamente.";
} else {
    echo "Error al agregar la columna: " . $conexion->error;
}

$conexion->close();
?>
