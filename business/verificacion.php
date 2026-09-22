<?php
session_start();

require_once __DIR__ . '/../data/users.php';
require_once __DIR__ . '/../data/paths.php';

// Si ya hay sesión activa, redirigir según el rol
if (isset($_SESSION['user_id'])) {
    header('Location: ' . $userService->redirectForRole($_SESSION['user_id']));
    exit;
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $paths->url('/presentation/login/index.php'));
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: ' . $paths->url('/presentation/login/index.php?error=empty'));
    exit;
}

try {
    $user = $userService->authenticate($username, $password);
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    header('Location: ' . $paths->url('/presentation/login/index.php?error=database'));
    exit;
}

if ($user !== null) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['cedula'] = $user['cedula'];
    header('Location: ' . $userService->redirectForRole($_SESSION['user_id']));
    exit;
}

header('Location: ' . $paths->url('/presentation/login/index.php?error=invalid'));
exit;
