<?php
session_start();

require_once __DIR__ . '/../data/users.php';

$usersUrl = $paths->url('/presentation/coordinacion/GestionUsers/index.php');

$sessionRole = $userService->normalizeRole($_SESSION['user_id'] ?? '');

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '' || !in_array($sessionRole, ['coordinacion'], true)) {
    header('Location: ' . $paths->url('/presentation/login/index.php'));
    exit;
}
$cedula = trim($_POST['cedula'] ?? '');
$currentUsername = trim($_POST['nombre_actual'] ?? '');
$newUsername = trim($_POST['nombre'] ?? '');
$password = $_POST['contrasena'] ?? '';
$role = strtolower(trim($_POST['rol'] ?? ''));
$allowedRoles = ['docente', 'soporte', 'coordinacion', 'dire'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $currentUsername === '' || $newUsername === '' || !in_array($role, $allowedRoles, true)) {
    header('Location: ' . $usersUrl . '?error=empty');
    exit;
}

if (in_array($userService->roleOf($currentUsername), ['coordinacion'], true)) {
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '' || !in_array($sessionRole, ['coordinacion'], true)) {
    header('Location: ' . $paths->url('/presentation/login/index.php'));
    exit;
}
    $role = 'coordinacion';
}

try {
    $userService->update($currentUsername, $newUsername, $password, $role, $cedula);
    if (($_SESSION['username'] ?? '') === $currentUsername) {
        $_SESSION['username'] = $newUsername;
    }
    header('Location: ' . $usersUrl . '?success=updated');
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) {
        header('Location: ' . $usersUrl . '?error=duplicate');
    } else {
        error_log($exception->getMessage());
        header('Location: ' . $usersUrl . '?error=database');
    }
} catch (RuntimeException $exception) {
    header('Location: ' . $usersUrl . '?error=coordinacion_exists');
}
exit;