<?php

require_once __DIR__ . '/database.php';

$nombre = 'coordinacion';
$contrasena = 'coordinacion123';
$rol = 'coordinacion';

$connection = getDatabaseConnection();
$statement = $connection->prepare(
    'INSERT INTO USUARIO (nombre, contrasena, rol) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE contrasena = VALUES(contrasena), rol = VALUES(rol)'
);
$contrasenaHasheada = password_hash($contrasena, PASSWORD_DEFAULT);
$statement->bind_param('sss', $nombre, $contrasenaHasheada, $rol);
$statement->execute();

echo "Usuario coordinacion creado correctamente.\n";