<?php
require_once __DIR__ . '/data/paths.php';

header('Location: ' . $paths->url('/presentation/login/index.php'));
exit;
