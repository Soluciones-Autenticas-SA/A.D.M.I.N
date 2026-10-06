<?php
require_once __DIR__ . '/../data/paths.php';

session_start();
session_unset();
session_destroy();

header('Location: ' . $paths->url('/presentation/login/index.php'));
exit;
