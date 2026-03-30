<?php
require '../../vendor/autoload.php';

session_start();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// 1) Conexión a tu base de datos
include '../../database/conexion.php'; // Ajusta la ruta a tu archivo de conexión

// Get POST data
$piso = $_POST['piso'] ?? null;
$ubicacion_id = $_POST['ubicacion_id'] ?? null;
if ($ubicacion_id !== null && is_numeric($ubicacion_id)) {
    $ubicacion_id = (int)$ubicacion_id;
} else {
    $ubicacion_id = null; // Asegurar que sea null si no es válido
}

// Get current logged-in user from session
$usuario_user = $_SESSION['usuario_user'] ?? null;

// --- Fetch data for the Excel file headers (user, responsible, director) ---

// Fetch current user's info
$currentUser = null;
if ($usuario_user) {
    $queryUser = "SELECT usuario_cargo, usuario_nombre, usuario_apellido, usuario_ci_nac, usuario_ci FROM usuario WHERE usuario_user = ?";
    $stmtUser = $conexion->prepare($queryUser);
    $stmtUser->bind_param('s', $usuario_user);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();
    if ($user = $resultUser->fetch_assoc()) {
        $currentUser = $user;
    }
    $stmtUser->close();
}

// Fetch encargado_dependencia (responsible of area) and ubicacion_nombre, 
// using the ubicacion_id if available, otherwise get a default or handle as null.
$responsable = null;
$departamento_nombre = "Reporte General"; // Default name
$ubicacion_info = null;

if ($ubicacion_id) {
    $queryUbicacion = "SELECT encargado_dependencia_ci, encargado_dependencia_cargo, ubicacion_nombre, ubicacion_piso FROM ubicacion WHERE ubicacion_id = ?";
    $stmtUbi = $conexion->prepare($queryUbicacion);
    $stmtUbi->bind_param('i', $ubicacion_id);
    $stmtUbi->execute();
    $resultUbi = $stmtUbi->get_result();
    if ($ubicacion_info = $resultUbi->fetch_assoc()) {
        $departamento_nombre = $ubicacion_info['ubicacion_nombre'];
        $encargado_ci = $ubicacion_info['encargado_dependencia_ci'];
        $cargo_encargado = $ubicacion_info['encargado_dependencia_cargo'];

        // Get encargado_dependencia_ci info from usuario table
        $queryEncargado = "SELECT usuario_nombre, usuario_apellido, usuario_ci_nac, usuario_ci FROM usuario WHERE usuario_ci = ?";
        $stmtEnc = $conexion->prepare($queryEncargado);
        $stmtEnc->bind_param('s', $encargado_ci);
        $stmtEnc->execute();
        $resultEnc = $stmtEnc->get_result();
        if ($encargado = $resultEnc->fetch_assoc()) {
            $responsable = [
                'nombre' => $encargado['usuario_nombre'] . ' ' . $encargado['usuario_apellido'],
                'ci' => $encargado['usuario_ci_nac'] . ' – ' . $encargado['usuario_ci'],
                'cargo' => $cargo_encargado
            ];
        }
        $stmtEnc->close();
    }
    $stmtUbi->close();
} elseif ($piso) {
    // If only floor is selected, the report is for the entire floor, so responsible is null
    $departamento_nombre = "Piso " . $piso;
}


// Fetch director de administración (ubicacion_id = 9)
$director = null;
$directorCargo = null;
$directorNombre = null;
$directorCI = null;
$queryDirector = "SELECT encargado_dependencia_cargo, encargado_dependencia_ci FROM ubicacion WHERE ubicacion_id = 9";
$stmtDir = $conexion->prepare($queryDirector);
$stmtDir->execute();
$resultDir = $stmtDir->get_result();
if ($dir = $resultDir->fetch_assoc()) {
    $directorCargo = $dir['encargado_dependencia_cargo'];
    $directorCI_raw = $dir['encargado_dependencia_ci']; // CI sin formato
    $queryDirUser = "SELECT usuario_nombre, usuario_apellido, usuario_ci_nac, usuario_ci FROM usuario WHERE usuario_ci = ?";
    $stmtDirUser = $conexion->prepare($queryDirUser);
    $stmtDirUser->bind_param('s', $directorCI_raw);
    $stmtDirUser->execute();
    $resultDirUser = $stmtDirUser->get_result();
    if ($dirUsuario = $resultDirUser->fetch_assoc()) {
        $directorNombre = $dirUsuario['usuario_nombre'] . ' ' . $dirUsuario['usuario_apellido'];
        $directorCI = $dirUsuario['usuario_ci_nac'] . ' – ' . $dirUsuario['usuario_ci']; // Formatear CI
    }
    $stmtDirUser->close();
}
$stmtDir->close();

// --- Query bienes asignados filtered by selected area (ubicacion_id) OR floor (piso) ---

// Base Query
$query = "
SELECT
    u.usuario_cargo,
    CONCAT(u.usuario_nombre, ' ', u.usuario_apellido) AS nombre_completo,
    CONCAT(u.usuario_ci_nac, ' – ', u.usuario_ci) AS cedula,
    b.bien_id AS id_bien,                   
    b.bien_serie AS numero_bien,
    CONCAT(t.tipo_nombre) AS descripcion,
    b.bien_descripcion AS caracteristicas,
    m.marca_nombre AS marca,
    mo.modelo_nombre AS modelo,
    b.bien_serial AS serial,
    '' AS observaciones
FROM asignacion a
INNER JOIN bien b ON a.bien_id = b.bien_id
INNER JOIN usuario u ON a.usuario_ci = u.usuario_ci
INNER JOIN tipo t ON b.tipo_id = t.tipo_id
INNER JOIN marca m ON b.marca_id = m.marca_id
INNER JOIN modelo mo ON b.modelo_id = mo.modelo_id
INNER JOIN ubicacion ub ON a.ubicacion_id = ub.ubicacion_id
WHERE a.oculto_id = 1
";

$params = [];
$types = '';

if ($ubicacion_id) {
    $query .= " AND a.ubicacion_id = ?";
    $types .= 'i';
    $params[] = $ubicacion_id;
} elseif ($piso) {
    $query .= " AND ub.ubicacion_piso = ?";
    $types .= 's';
    $params[] = $piso;
} else {
    die('Error: debe seleccionar un área o un piso para generar el reporte.');
}

$query .= " ORDER BY u.usuario_apellido, b.bien_id";

$stmt = $conexion->prepare($query);

if (!empty($params)) {
    // Prepend $stmt with the $types string
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$bienes = [];
while ($row = $result->fetch_assoc()) {
    $bienes[] = $row;
}
$stmt->close();

// --- Build dynamic firmaDatos based on queries and current user ---
$firmaDatos = [];

// 1. Responsable de la Dependencia (Puede ser vacío si es reporte de piso general)
if ($responsable && $ubicacion_id) { // Solo si hay una ubicación específica seleccionada
    $firmaDatos[] = [
        't1' => 'RESPONSABLE (E) DE LA DEPENDENCIA',
        'n'  => strtoupper($responsable['nombre']),
        'c'  => strtoupper($responsable['ci'])
    ];
} else {
    // Ocupa el espacio A-C, pero deja los campos de nombre y CI vacíos si es reporte general de piso
    $firmaDatos[] = [
        't1' => ($ubicacion_id ? 'RESPONSABLE (E) DE LA DEPENDENCIA' : ''),
        'n'  => ($ubicacion_id ? 'NO ASIGNADO' : ''),
        'c'  => ''
    ];
}

// 2. Director de Administración (Bloque D-F)
if ($directorNombre && $directorCargo && $directorCI) {
    $firmaDatos[] = [
        't1' => strtoupper($directorCargo),
        'n'  => strtoupper($directorNombre),
        'c'  => strtoupper($directorCI)
    ];
} else {
    $firmaDatos[] = [
        't1' => 'DIRECTOR (E) DE ADMINISTRACIÓN',
        'n'  => 'NO ASIGNADO',
        'c'  => ''
    ];
}

// 3. Current User (The one who generates the report) (Bloque G-J)
if ($currentUser) {
    $firmaDatos[] = [
        't1' => strtoupper($currentUser['usuario_cargo']),
        'n'  => strtoupper($currentUser['usuario_nombre'] . ' ' . $currentUser['usuario_apellido']),
        'c'  => strtoupper($currentUser['usuario_ci_nac'] . ' – ' . $currentUser['usuario_ci'])
    ];
} else {
    $firmaDatos[] = [
        't1' => 'USUARIO ACTUAL',
        'n'  => 'NO DISPONIBLE',
        'c'  => ''
    ];
}


// 3) Crear y llenar el Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// --- ESTILOS COMUNES ---
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
    'alignment' => [
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
];

// --- ENCABEZADO INSTITUCIONAL ---
$sheet->mergeCells('A1:A4');
$sheet->setCellValue('A1', 'JDJ');
$sheet->getStyle('A1:A4')->applyFromArray($styleArray)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);

$sheet->mergeCells('B1:D1');
$sheet->setCellValue('B1', 'REPÚBLICA BOLIVARIANA DE VENEZUELA');
$sheet->mergeCells('B2:D2');
$sheet->setCellValue('B2', 'JURISDICCIÓN DISCIPLINARIA JUDICIAL');
$sheet->mergeCells('B3:D3');
$sheet->mergeCells('B4:D4');
$sheet->setCellValue('B4', 'PRESIDENCIA');
$sheet->getStyle('B1:D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getStyle('B1:D4')->getFont()->setBold(true);

$sheet->mergeCells('E1:I3');
$sheet->setCellValue('E1', 'INVENTARIO ACTA DE ASIGNACIÓN DE BIENES PÚBLICOS');
$sheet->getStyle('E1:I3')->applyFromArray($styleArray)->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('E1:I3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

$sheet->mergeCells('J1:J4');
$sheet->setCellValue('J1', 'ESCUDO');
$sheet->getStyle('J1:J4')->applyFromArray($styleArray)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// --- INFORMACIÓN GENERAL ---
$dt = new DateTime('now', new DateTimeZone('America/Caracas'));
$fecha_actual = $dt->format('d/m/Y');
$hora_actual = $dt->format('h:i A');
$año_actual = $dt->format('Y');

$sheet->mergeCells('A5:D5');
$sheet->setCellValue('A5', 'Realizado por: DIRECCIÓN DE ADMINISTRACIÓN BIENES PÚBLICOS - ' . $año_actual);

$sheet->mergeCells('E5:H5');
$sheet->setCellValue('E5', "INVENTARIO: Fecha de inicio: $fecha_actual    Fecha de termino: $fecha_actual");

$sheet->mergeCells('I5:J5');
$sheet->setCellValue('I5', "HORA: $hora_actual        AÑO $año_actual");

$sheet->getStyle('A5:J5')->applyFromArray($styleArray)->getFont()->setBold(true);

// --- RESPONSABLE Y UBICACIÓN ---
$sheet->mergeCells('A6:D6');
$sheet->setCellValue('A6', 'NOMBRE Y APELLIDO DE LA AUTORIDAD DE LA DEPENDENCIA');
$sheet->mergeCells('E6:H6');
$sheet->setCellValue('E6', 'CARGO');
$sheet->mergeCells('I6:J6');
$sheet->setCellValue('I6', 'UNIDAD DE ADSCRIPCIÓN');

$sheet->mergeCells('A7:D7');
$sheet->setCellValue('A7', strtoupper($responsable['nombre'] ?? 'NO ASIGNADO'));
$sheet->mergeCells('E7:H7');
$sheet->setCellValue('E7', strtoupper($responsable['cargo'] ?? 'NO ASIGNADO'));
$sheet->mergeCells('I7:J7');
$sheet->setCellValue('I7', 'JURISDICCIÓN DISCIPLINARIA JUDICIAL');

$sheet->mergeCells('A8:D8');
$sheet->setCellValue('A8', 'DENOMINACIÓN / UBICACIÓN');
$sheet->mergeCells('E8:H8');
$sheet->setCellValue('E8', 'DEPENDENCIA');
$sheet->mergeCells('I8:J8');
$sheet->setCellValue('I8', 'CÓDIGO JDJ');

$piso_display = $piso ? "PISO " . $piso : "TORRE FALCÓN - PISO 10"; // Dynamic or default
$ubicacion_display = $departamento_nombre;

$sheet->mergeCells('A9:D9');
$sheet->setCellValue('A9', "TORRE FALCÓN - $piso_display" . ($ubicacion_id ? " - $ubicacion_display" : ""));
$sheet->mergeCells('E9:H9');
$sheet->setCellValue('E9', 'JURISDICCIÓN DISCIPLINARIA JUDICIAL');
$sheet->mergeCells('I9:J9');
$sheet->setCellValue('I9', '01-06');

$sheet->getStyle('A6:J9')->applyFromArray($styleArray)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
$sheet->getStyle('A6:J6')->getFont()->setBold(true);
$sheet->getStyle('A8:J8')->getFont()->setBold(true);


// --- TEXTO LEGAL ---
$sheet->mergeCells('A10:J11');
$sheet->setCellValue('A10', 'Por medio de la presente Acta se hace constar que se asigna al funcionario antes descrito en buenas condiciones de uso y conservación los Bienes Públicos con las características que a continuación se describen: para ser utilizado como responsable Patrimonial de uso y custodio de dichos bienes, dentro de las instalaciones de la Jurisdicción Disciplinaria Judicial, en el área de trabajo donde se  desempeña sus funciones, el cual se compromete a tomar las medidas necesarias para evitar el deterioro acelerado, hurto, robo, extravío o pérdida de los mismos, quedando entendido que la negligencia o impericia en el mal manejo de los bienes asignados, acarreará responsabilidades disciplinarias, administrativas, penales o civiles de acuerdo con lo establecido en los artículo 6° y 21° de la Ley Contra la Corrupción, artículo 103° de la Ley de Bienes Públicos y demás Leyes que apliquen la materia.');
$sheet->getStyle('A10:J11')->applyFromArray($styleArray)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_JUSTIFY)->setWrapText(true);

// --- ENCABEZADOS TABLA ---
$rowHeader = 13;
$sheet->setCellValue('A' . $rowHeader, 'Cargo Actual');
$sheet->setCellValue('B' . $rowHeader, 'Nombres y Apellidos del Funcionario');
$sheet->setCellValue('C' . $rowHeader, 'Cédula de Identidad');
$sheet->setCellValue('D' . $rowHeader, 'Nº de Bien');
$sheet->setCellValue('E' . $rowHeader, 'Descripción / Componente');
$sheet->setCellValue('F' . $rowHeader, 'Características');
$sheet->setCellValue('G' . $rowHeader, 'Marca');
$sheet->setCellValue('H' . $rowHeader, 'Modelo');
$sheet->setCellValue('I' . $rowHeader, 'Serial');
$sheet->setCellValue('J' . $rowHeader, 'Observaciones');

$sheet->getStyle('A' . $rowHeader . ':J' . $rowHeader)->applyFromArray($styleArray);
$sheet->getStyle('A' . $rowHeader . ':J' . $rowHeader)->getFont()->setBold(true);
$sheet->getStyle('A' . $rowHeader . ':J' . $rowHeader)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// --- LLENAR TABLA CON BIENES ---
$row = $rowHeader + 1;
foreach ($bienes as $bien) {
    $sheet->setCellValue('A' . $row, $bien['usuario_cargo']);
    $sheet->setCellValue('B' . $row, strtoupper($bien['nombre_completo']));
    $sheet->setCellValue('C' . $row, $bien['cedula']);
    $sheet->setCellValue('D' . $row, $bien['numero_bien']);
    $sheet->setCellValue('E' . $row, strtoupper($bien['descripcion']));
    $sheet->setCellValue('F' . $row, strtoupper($bien['caracteristicas']));
    $sheet->setCellValue('G' . $row, strtoupper($bien['marca']));
    $sheet->setCellValue('H' . $row, strtoupper($bien['modelo']));
    $sheet->setCellValue('I' . $row, strtoupper($bien['serial']));
    $sheet->setCellValue('J' . $row, $bien['observaciones']);

    $sheet->getStyle('A' . $row . ':J' . $row)->applyFromArray($styleArray);
    $sheet->getStyle('A' . $row . ':J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('E' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00'); // Yellow fill
    $row++;
}

// --- SECCIÓN DE FIRMAS AJUSTADA ---
$firmasInicio = $row + 2;

// Definir los rangos de columnas para cada firma: [col_inicio, col_fin]
// Bloque 1: A-C (3 columnas)
// Bloque 2: D-F (3 columnas)
// Bloque 3: G-J (4 columnas)
$colRanges = [
    ['A', 'C'],
    ['D', 'F'],
    ['G', 'J']
];

$numFirmas = count($firmaDatos);

for ($i = 0; $i < $numFirmas; $i++) {
    $colStart = $colRanges[$i][0];
    $colEnd = $colRanges[$i][1];

    if ($firmaDatos[$i]['t1'] !== '') { // Solo dibujar si no es intencionalmente vacío
        // Cargo (Row $firmasInicio)
        $sheet->mergeCells("$colStart$firmasInicio:$colEnd$firmasInicio");
        $sheet->setCellValue("$colStart$firmasInicio", $firmaDatos[$i]['t1']);
        $sheet->getStyle("$colStart$firmasInicio:$colEnd$firmasInicio")->getFont()->setBold(true);
        
        // Linea para Firma (Row $firmasInicio+1)
        $sheet->mergeCells("$colStart" . ($firmasInicio+1) . ":" . "$colEnd" . ($firmasInicio+1));
        $sheet->getStyle("$colStart" . ($firmasInicio+1) . ":" . "$colEnd" . ($firmasInicio+1))->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
        
        // Nombre (Row $firmasInicio+2)
        $sheet->mergeCells("$colStart" . ($firmasInicio+2) . ":" . "$colEnd" . ($firmasInicio+2));
        $sheet->setCellValue("$colStart" . ($firmasInicio+2), $firmaDatos[$i]['n']);
        
        // Cédula (Row $firmasInicio+3)
        $sheet->mergeCells("$colStart" . ($firmasInicio+3) . ":" . "$colEnd" . ($firmasInicio+3));
        $sheet->setCellValue("$colStart" . ($firmasInicio+3), $firmaDatos[$i]['c']);
        
        // 'FIRMA:' label (Row $firmasInicio+4)
        $sheet->mergeCells("$colStart" . ($firmasInicio+4) . ":" . "$colEnd" . ($firmasInicio+4));
        $sheet->setCellValue("$colStart" . ($firmasInicio+4), 'FIRMA:');
        
        // Apply alignment to the entire signature block
        $sheet->getStyle("$colStart$firmasInicio:$colEnd" . ($firmasInicio+4))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("$colStart$firmasInicio:$colEnd" . ($firmasInicio+4))->applyFromArray($styleArray);
    }
}


// --- ANCHO DE COLUMNAS ---
foreach(range('A','J') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Prepare dynamic filename for download based on ubicacion_nombre/piso and fecha
$dt = new DateTime('now', new DateTimeZone('America/Caracas')); // Venezuela time zone
$formattedDate = $dt->format('Ymd_His');

// Sanitize name for filename usage
$nameForFile = $departamento_nombre;
if ($piso && !$ubicacion_id) {
    $nameForFile = "Piso_" . $piso;
}
$safeName = preg_replace('/[^A-Za-z0-9]/', '_', $nameForFile);

// Construct filename
$filename = "inventario_{$safeName}_{$formattedDate}.xlsx";

// --- GUARDAR ARCHIVO EN /files/reportes_inventario ---
// Definir ruta para guardar archivo
$pathGuardar = __DIR__ . '/../../files/reportes_inventario/' . $filename;
$writer = new Xlsx($spreadsheet);
// Guardar archivo en disco
$writer->save($pathGuardar);

// --- DESCARGAR ARCHIVO ---
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"{$filename}\"");
header('Cache-Control: max-age=0');

// Enviar archivo al navegador para descarga
$writer->save('php://output');
exit;
?>