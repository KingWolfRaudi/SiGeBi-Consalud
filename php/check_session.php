<?php
// Evita que se cachee la respuesta
header('Cache-Control: no-cache, must-revalidate');
header('Content-Type: application/json');

session_start();

$response = [];

if (isset($_SESSION['usuario_user'])) {
    $response['logged_in'] = true;
} else {
    $response['logged_in'] = false;
}

echo json_encode($response);
exit; // Termina el script rápidamente
?>