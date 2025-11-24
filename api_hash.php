<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método no permitido. Usa POST'
    ]);
    exit();
}

// Verificar que se envió un archivo
if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] === UPLOAD_ERR_NO_FILE) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'No se envió ningún archivo PDF'
    ]);
    exit();
}

$file = $_FILES['pdf'];

// Validar errores de subida
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Error al subir el archivo: ' . $file['error']
    ]);
    exit();
}

// Validar que sea un PDF
$fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($fileType !== 'pdf') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'El archivo debe ser un PDF'
    ]);
    exit();
}

// Generar hash SHA-256
$sha256 = hash_file('sha256', $file['tmp_name']);

// Respuesta exitosa
http_response_code(200);
echo json_encode([
    'success' => true,
    'filename' => $file['name'],
    'size' => $file['size'],
    'sha256' => $sha256,
    'timestamp' => date('Y-m-d H:i:s')
]);
?>