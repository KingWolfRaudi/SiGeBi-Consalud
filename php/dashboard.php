<?php

session_start();

// 1. Validar la Sesión
if (!isset($_SESSION['usuario_user'])) {
    header('Location: ../index.php'); // Redirige al login para reautenticación
    exit;
}

$usuario_user = $_SESSION['usuario_user'];
$rol_id = isset($_SESSION['rol_id']) ? (int)$_SESSION['rol_id'] : 0; 
$rol_nombre = isset($_SESSION['rol_nombre']) ? $_SESSION['rol_nombre'] : 'Rol no definido';
$usuario_nombre = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Nombre no definido';
$usuario_apellido = isset($_SESSION['usuario_apellido']) ? $_SESSION['usuario_apellido'] : 'Apellido no definido';

// 2. Definición de la carpeta solicitada
$ruta_completa_solicitada = isset($_GET['view']) ? trim($_GET['view'], '/') : 'comunes/home'; 
$segmentos_ruta = explode('/', $ruta_completa_solicitada);
$carpeta_solicitada = $segmentos_ruta[0];
$nombre_archivo = end($segmentos_ruta); 

// 3. DEFINICIÓN DE PERMISOS POR ROL_ID Y CARPETA
$carpetas_permitidas = [
    // ... (Mantener la definición de roles) ...
    1 => ['admin', 'supervisor', 'tecnicos', 'comunes'],
    2 => ['supervisor', 'tecnicos', 'comunes'],
    3 => ['comunes', 'tecnicos'],
    4 => ['supervisor', 'tecnicos' , 'comunes'],
    5 => ['comunes'],
];

// 4. VERIFICACIÓN DE ACCESO
$acceso_permitido = false;
$error_type = null; // 'acceso_denegado' o '404'

if (array_key_exists($rol_id, $carpetas_permitidas) && in_array($carpeta_solicitada, $carpetas_permitidas[$rol_id])) {
    $ruta_vista_contenido_php = "../vistas/{$carpeta_solicitada}/{$nombre_archivo}.php";
    $ruta_vista_contenido_html = "../vistas/{$carpeta_solicitada}/{$nombre_archivo}.html";
    if (file_exists($ruta_vista_contenido_php) && is_file($ruta_vista_contenido_php)) {
        $acceso_permitido = true;
        $ruta_vista_contenido = $ruta_vista_contenido_php;
    } elseif (file_exists($ruta_vista_contenido_html) && is_file($ruta_vista_contenido_html)) {
        $acceso_permitido = true;
        $ruta_vista_contenido = $ruta_vista_contenido_html;
    } else {
        $error_type = '404'; // La carpeta es accesible, pero el archivo no existe
    }
} else {
    $error_type = 'acceso_denegado'; // El rol no tiene acceso a la carpeta
}


// 5. MANEJO DE VISTA / ERROR
if ($acceso_permitido) {

    include($ruta_vista_contenido); 
    
} else {
    // Si hay un error de acceso o 404, generamos una página HTML completa con la alerta.
    
    $titulo_error = ($error_type === 'acceso_denegado') ? "Acceso Denegado" : "Error 404: Vista No Encontrada";
    $mensaje_error = ($error_type === 'acceso_denegado') 
        ? ". ". htmlspecialchars($usuario_nombre) ." ". htmlspecialchars($usuario_apellido) . " , usted no posee permisos suficientes para acceder al Directorio " 
        : "". htmlspecialchars($usuario_nombre) ." ". htmlspecialchars($usuario_apellido) .", La ruta solicitada no existe";
    $ruta_redireccion = 'dashboard.php?view=comunes/home'; // Redirigir al inicio
    
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Error de Acceso</title>
        <link rel="stylesheet" href="../css/sweetalert2.css">
        <style>
        body {
            /* Color de fondo principal */
            background-color: #2B2B2C; 
            /* Para que el body ocupe toda la ventana */
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center; /* Centra verticalmente */
            justify-content: center; /* Centra horizontalmente */
            font-family: 'Roboto', sans-serif; /* Puedes usar la fuente que usa tu tema */
        }
        /* Esto es opcional, SweetAlert2 suele manejar su centrado */
        .swal2-container {
            align-items: center !important;
        }
    </style>
    </head>
    <body>
        <script src="../js/sweetalert2.min.js"></script>
        <script>
            // Muestra la alerta
            swal({
                title: '<?php echo $titulo_error; ?>',
                text: '<?php echo $mensaje_error; ?>',
                type: 'error',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false
            }, function() {
                // Redirige después de aceptar la alerta
                window.location.href = '<?php echo $ruta_redireccion; ?>';
            });
        </script>
    </body>
    </html>
    <?php
}

?>