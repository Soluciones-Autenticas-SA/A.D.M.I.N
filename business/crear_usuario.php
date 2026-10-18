<?php
require_once __DIR__ . '/Api/api.php';
require_once __DIR__ . '/../data/users.php';
requireRole(['coordinacion']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php'));
    exit;
}

$cedula = trim($_POST['cedula'] ?? '');
$username = trim($_POST['nombre'] ?? '');
$password = $_POST['contrasena'] ?? '';
$role = strtolower(trim($_POST['rol'] ?? ''));
$allowedRoles = ['docente', 'soporte', 'coordinacion', 'dire'];

if ($username === '' || $password === '' || !in_array($role, $allowedRoles, true) || $cedula === '') {
    header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php?error=empty'));
    exit;
}

if (!preg_match('/\A[0-9]+\z/', $cedula)) {
    header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php?error=invalid_cedula'));
    exit;
}

try {
    $userService->create($cedula, $username, $password, $role);
    header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php?success=created'));
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) {
        header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php?error=duplicate'));
    } else {
        error_log($exception->getMessage());
        header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php?error=database'));
    }
} catch (RuntimeException $exception) {
    header('Location: ' . $paths->url('/presentation/coordinacion/GestionUsers/index.php?error=coordinacion_exists'));
}
exit;
