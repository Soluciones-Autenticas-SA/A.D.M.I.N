<?php
session_start();

require_once __DIR__ . '/../data/users.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== 'admin') {
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/login/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/cordinacion/GestionUsers/index.php');
    exit;
}

$username = trim($_POST['nombre'] ?? '');
$password = $_POST['contrasena'] ?? '';
$role = strtolower(trim($_POST['rol'] ?? ''));
$allowedRoles = ['docente', 'soporte', 'admin', 'dire'];

if ($username === '' || $password === '' || !in_array($role, $allowedRoles, true)) {
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/cordinacion/GestionUsers/index.php?error=empty');
    exit;
}

try {
    createUser($username, $password, $role);
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/cordinacion/GestionUsers/index.php?success=created');
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) {
        header('Location: /proyectoAdmin/A.D.M.I.N/presentation/cordinacion/GestionUsers/index.php?error=duplicate');
    } else {
        error_log($exception->getMessage());
        header('Location: /proyectoAdmin/A.D.M.I.N/presentation/cordinacion/GestionUsers/index.php?error=database');
    }
}
exit;
