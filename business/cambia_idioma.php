<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../data/paths.php';

$idiomasPermitidos = ['es', 'en'];
$idiomaSeleccionado = filter_input(INPUT_GET, 'lang', FILTER_DEFAULT);

if (in_array($idiomaSeleccionado, $idiomasPermitidos, true)) {
    $_SESSION['lang'] = $idiomaSeleccionado;
}

$rutaRetorno = $_GET['return'] ?? '';
$retornoSeguro = is_string($rutaRetorno)
    && str_starts_with($rutaRetorno, '/')
    && !str_starts_with($rutaRetorno, '//')
    && parse_url($rutaRetorno, PHP_URL_HOST) === null
    && parse_url($rutaRetorno, PHP_URL_SCHEME) === null
    && !str_contains($rutaRetorno, '\\')
    && !preg_match('/[\r\n]/', $rutaRetorno);

header('Location: ' . ($retornoSeguro ? $rutaRetorno : $paths->url('/presentation/login/index.php')));
exit;