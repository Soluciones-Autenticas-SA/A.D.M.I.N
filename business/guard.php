<?php
require_once __DIR__ . '/../data/paths.php';

/**
 * Guard global de sesión.
 * Incluir con require_once al inicio de cada página protegida.
 *
 * Uso según profundidad del archivo que lo incluye:
 *   Nivel 1 (ej: presentation/coordinacion/index.php):
 *     require_once __DIR__ . '/../../business/guard.php';
 *
 *   Nivel 2 (ej: presentation/coordinacion/GestionUsers/index.php):
 *     require_once __DIR__ . '/../../business/guard.php';
 *
 *   Nivel 3 (ej: presentation/soporte/VerIncidencias/FormIncidencias/index.php):
 *     require_once __DIR__ . '/../../business/guard.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header('Location: ' . appUrl('/presentation/login/index.php'));
    exit;
}
