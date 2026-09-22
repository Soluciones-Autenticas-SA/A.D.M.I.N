<?php
session_start();

require_once __DIR__ . '/../data/users.php';

$sessionRole = $userService->normalizeRole($_SESSION['user_id'] ?? '');

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '' || !in_array($sessionRole, ['coordinacion'], true)) {
    header('Location: ' . $paths->url('/presentation/login/index.php'));
    exit;
}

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

try {
    $userService->create($username, $password, $role , $cedula);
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
