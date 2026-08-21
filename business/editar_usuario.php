<?php
session_start();

require_once __DIR__ . '/../data/users.php';

$usersUrl = '/proyectoAdmin/A.D.M.I.N/presentation/coordinacion/GestionUsers/index.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_id'], ['coordinacion', 'admin'], true)) {
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/login/index.php');
    exit;
}

$currentUsername = trim($_POST['nombre_actual'] ?? '');
$newUsername = trim($_POST['nombre'] ?? '');
$password = $_POST['contrasena'] ?? '';
$role = strtolower(trim($_POST['rol'] ?? $_POST['rol_admin'] ?? ''));
$allowedRoles = ['docente', 'soporte', 'coordinacion', 'dire'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $currentUsername === '' || $newUsername === '' || !in_array($role, $allowedRoles, true)) {
    header('Location: ' . $usersUrl . '?error=empty');
    exit;
}

if (in_array(getUserRole($currentUsername), ['admin', 'coordinacion'], true)) {
    $role = 'coordinacion';
}

try {
    updateUser($currentUsername, $newUsername, $password, $role);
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
    header('Location: ' . $usersUrl . '?error=admin_exists');
}
exit;