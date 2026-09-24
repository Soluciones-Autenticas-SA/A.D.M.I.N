<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../data/database.php';
require_once __DIR__ . '/../data/paths.php';

//validar
if (!isset($_SESSION['user_id']) || !in_array(strtolower((string) $_SESSION['user_id']), ['coordinacion', 'dire'], true)) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}
try {
    $db = new DatabaseConnection();
    $conn = $db->connection;

    $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    $tiemposPorMes = array_fill(1, 12, 0.0);
    $year = (int) date('Y');

    $result = $conn->query(
        "SELECT MONTH(i.fecha_solucion) AS mes,
                AVG(TIMESTAMPDIFF(MINUTE, i.fecha_creacion,
                    TIMESTAMP(i.fecha_solucion, i.hora_solucion)) / 60) AS horas
         FROM INCIDENCIA i
         WHERE i.estado = 'resuelta'
           AND i.fecha_solucion IS NOT NULL
           AND i.hora_solucion IS NOT NULL
           AND YEAR(i.fecha_solucion) = $year
         GROUP BY MONTH(i.fecha_solucion)"
    );
    while ($row = $result->fetch_assoc()) {
        $tiemposPorMes[(int) $row['mes']] = round((float) $row['horas'], 2);
    }

    $tiempos = [
        'labels' => $meses,
        'valores' => array_values($tiemposPorMes),
    ];

    $distribucion = ['labels' => [], 'valores' => []];
    $result = $conn->query(
        "SELECT COALESCE(NULLIF(r.aula, ''), 'Sin registro') AS aula, COUNT(*) AS total
         FROM INCIDENCIA i
         LEFT JOIN REGISTRO r ON r.ID = COALESCE(
             i.registro_id,
             (SELECT r2.ID
              FROM REGISTRO r2
              WHERE r2.cedula = i.cedula
              ORDER BY r2.fecha_creacion DESC, r2.ID DESC
              LIMIT 1)
         )
         GROUP BY aula
         ORDER BY total DESC, aula"
    );
    while ($row = $result->fetch_assoc()) {
        $distribucion['labels'][] = $row['aula'];
        $distribucion['valores'][] = (int) $row['total'];
    }

    $errores = [
        'labels' => [],
        'valores' => [],
    ];
    $result = $conn->query(
        'SELECT tipo, COUNT(*) AS total
         FROM INCIDENCIA
         GROUP BY tipo
         ORDER BY total DESC, tipo'
    );
    while ($row = $result->fetch_assoc()) {
        $errores['labels'][] = $row['tipo'];
        $errores['valores'][] = (int) $row['total'];
    }

    $turnos = [];
    $result = $conn->query(
        "SELECT r.turno, COUNT(*) AS total
         FROM INCIDENCIA i
         INNER JOIN REGISTRO r ON r.ID = COALESCE(
             i.registro_id,
             (SELECT r2.ID
              FROM REGISTRO r2
              WHERE r2.cedula = i.cedula
              ORDER BY r2.fecha_creacion DESC, r2.ID DESC
              LIMIT 1)
         )
         GROUP BY r.turno
         ORDER BY total DESC, r.turno"
    );
    while ($row = $result->fetch_assoc()) {
        $turnos[] = ['label' => $row['turno'], 'total' => (int) $row['total']];
    }

    echo json_encode([
        'tiempos' => $tiempos,
        'distribucion' => $distribucion,
        'errores' => $errores,
        'turnos' => $turnos,
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}