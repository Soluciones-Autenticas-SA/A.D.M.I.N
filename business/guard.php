<?php
require_once __DIR__ . '/../data/paths.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header('Location: ' . $paths->url('/presentation/login/index.php'));
    exit;
}
