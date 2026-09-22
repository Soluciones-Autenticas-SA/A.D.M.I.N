<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../data/database.php';
require_once __DIR__ . '/../data/paths.php';

//validar
if (!isset($_SESSION['user_id']) || !in_array(strtolower((string) $_SESSION['user_id']), ['coordinacion', 'dire'], true)) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}
try{
    $db = new DatabaseConnection();
    $conn = $db->connection;

    // --- 1. Tiempos promedio por mes (Ejemplo cuando tengas tabla de incidencias) ---
    // SELECT MONTH(fecha_cierre) as mes, AVG(horas_reparacion) as promedio 
    // FROM INCIDENCIA WHERE estado = 'cerrada' GROUP BY MONTH(fecha_cierre)
    
    // Por ahora, como aún no hay registros, respuestas base:
    $tiempos = [
        'labels' => ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
        'valores' => [5, 9, 5, 0, 0, 0, 0, 0, 0, 9, 0, 0] 
    ];
    // Distribucion
    $distrubicion = [
        'labels' => ["Lab 1", "Lab 2", "Lab Redes", "Taller Hardware", "Taller Robótica"],
        'valores' => [5, 8, 6, 0, 0]
    ];
    // Errores comunes
    $errores = [
        'labels' => ["Sin Conectividad", "Falla de SO", "Periféricos", "Impresora", "Hardware"],
        'valores' => [0, 0, 0, 4, 3]
    ];
    echo json_encode([
        'tiempos' => $tiempos,
        'distribucion' => $distrubicion,
        'errores' => $errores
    ]);

} catch (Exception $e){
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}