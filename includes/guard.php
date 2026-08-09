<?php
/**
 * Guard global de sesión.
 * Incluir con require_once al inicio de cada página protegida.
 *
 * Uso según profundidad del archivo que lo incluye:
 *   Nivel 1 (ej: cordinacion/index.php):
 *     require_once __DIR__ . '/../includes/guard.php';
 *
 *   Nivel 2 (ej: cordinacion/GestionUsers/index.php):
 *     require_once __DIR__ . '/../../includes/guard.php';
 *
 *   Nivel 3 (ej: soporte/VerIncidencias/FormIncidencias/index.php):
 *     require_once __DIR__ . '/../../../includes/guard.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header('Location: /proyectoAdmin/A.D.M.I.N/login/index.php');
    exit;
}
