<?php
require_once __DIR__ . '/../data/paths.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header('Location: ' . $paths->url('/presentation/login/index.php'));
    exit;
}

function requireRole(array $roles): void
{
    $role = strtolower(trim((string) ($_SESSION['user_id'] ?? '')));

    if ($role === 'coordinacion') {
        return;
    }

    $allowedRoles = array_map(static fn (string $allowedRole): string => strtolower(trim($allowedRole)), $roles);

    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        exit('No tienes permisos para acceder a esta sección.');
    }
}
