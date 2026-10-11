<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$idiomasPermitidos = ['es', 'en'];
$idiomaActual = $_SESSION['lang'] ?? 'es';

if (!in_array($idiomaActual, $idiomasPermitidos, true)) {
    $idiomaActual = 'es';
}

$archivoIdioma = __DIR__ . '/../lang/' . $idiomaActual . '.php';
$traducciones = require $archivoIdioma;

function __t(string $clave): string {
    global $traducciones;
    return $traducciones[$clave] ?? $clave;
}