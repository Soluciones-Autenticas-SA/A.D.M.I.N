<?php
session_start();

require_once __DIR__ . '/../data/users.php';

$usersUrl = appUrl('/presentation/coordinacion/GestionUsers/index.php');

$sessionRole = rol($_SESSION['user_id'] ?? '');

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '' || !in_array($sessionRole, ['coordinacion'], true)) {
    header('Location: ' . appUrl('/presentation/login/index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $usersUrl);
    exit;
}

$username = trim($_POST['nombre'] ?? '');

if ($username === '' || in_array(getUserRole($username), ['coordinacion'], true)) {
    header('Location: ' . $usersUrl . '?error=protected');
    exit;
}

try {
    deleteUser($username);
    header('Location: ' . $usersUrl . '?success=deleted');
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1451) {
        header('Location: ' . $usersUrl . '?error=related');
    } else {
        error_log($exception->getMessage());
        header('Location: ' . $usersUrl . '?error=database');
    }
}
exit;