<?php

require_once __DIR__ . '/database.php';

$nombre = 'admin';
$contrasena = 'admin123';
$rol = 'admin';

$connection = getDatabaseConnection();
$statement = $connection->prepare(
    'INSERT INTO USUARIO (nombre, contrasena, rol) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE contrasena = VALUES(contrasena), rol = VALUES(rol)'
);
$contrasenaHasheada = password_hash($contrasena, PASSWORD_DEFAULT);
$statement->bind_param('sss', $nombre, $contrasenaHasheada, $rol);
$statement->execute();

echo "Usuario admin creado correctamente.\n";