<?php
require_once __DIR__ . '/Api/api.php';
requireRole(['docente']);

header('Content-Type: application/json; charset=utf-8');

if (strtolower(trim((string) ($_SESSION['user_id'] ?? ''))) !== 'docente') {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false]);
    exit;
}

$csrfToken = (string) ($_POST['csrf_token'] ?? '');
$sessionToken = (string) ($_SESSION['notification_csrf_token'] ?? '');
if ($sessionToken === '' || !hash_equals($sessionToken, $csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

$cedula = (string) ($_SESSION['cedula'] ?? '');
if ($cedula === '') {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

require_once __DIR__ . '/../data/database.php';
$database = new DatabaseConnection();
$statement = $database->connection->prepare(
    "UPDATE CONFIGURACION SET notificacion_leida = 1 WHERE cedula = ? AND estado = 'aceptada' AND notificacion_leida = 0"
);
$statement->bind_param('s', $cedula);
$statement->execute();
$statement->close();

echo json_encode(['success' => true]);