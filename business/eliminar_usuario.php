<?php
require_once __DIR__ . '/Api/api.php';
require_once __DIR__ . '/../data/users.php';
requireRole(['coordinacion']);

$usersUrl = $paths->url('/presentation/coordinacion/GestionUsers/index.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $usersUrl);
    exit;
}

$cedula = trim($_POST['cedula'] ?? '');
$currentUser = $cedula === '' ? null : $userService->findByCedula($cedula);

if ($cedula === '' || ($currentUser['role'] ?? null) === 'coordinacion') {
    header('Location: ' . $usersUrl . '?error=protected');
    exit;
}

try {
    $userService->delete($cedula);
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