<?php
session_start();

require_once __DIR__ . '/../data/users.php';

// Si ya hay sesión activa, redirigir según el rol
if (isset($_SESSION['user_id'])) {
    header('Location: ' . getRedirectByRole($_SESSION['user_id']));
    exit;
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/login/index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: /proyectoAdmin/A.D.M.I.N/presentation/login/index.php?error=empty');
    exit;
}

if (isset($USERS[$username]) && $USERS[$username]['password'] === $password) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $USERS[$username]['user_id'];
    header('Location: ' . getRedirectByRole($_SESSION['user_id']));
    exit;
}

header('Location: /proyectoAdmin/A.D.M.I.N/presentation/login/index.php?error=invalid');
exit;
