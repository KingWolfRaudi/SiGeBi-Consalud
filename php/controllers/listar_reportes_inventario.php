<?php
header('Content-Type: application/json');

// Ruta al directorio de reportes
$dir = __DIR__ . '/../../files/reportes_inventario/';

if (!is_dir($dir)) {
    echo json_encode(['error' => 'Directorio no encontrado']);
    exit;
}

$files = scandir($dir);
$reportes = [];

// Iteramos y obtenemos info de cada archivo (excluyendo . y ..)
foreach ($files as $file) {
    if ($file === '.' || $file === '..') {
        continue;
    }
    $filePath = $dir . $file;
    if (is_file($filePath)) {
        $size = filesize($filePath);
        $modTime = filemtime($filePath);
        $reportes[] = [
            'nombre' => $file,
            'tamano' => $size,
            'fecha_modificacion' => date('Y-m-d H:i:s', $modTime),
            'ruta_relativa' => "../../files/reportes_inventario/" . rawurlencode($file)
        ];
    }
}

echo json_encode($reportes);
exit;
?>
