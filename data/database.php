<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function getDatabaseConnection(): mysqli
{
    $connection = new mysqli('localhost', 'root', '');
    $connection->set_charset('utf8mb4');
    $connection->query(
        'CREATE DATABASE IF NOT EXISTS ADMIN CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    $connection->select_db('ADMIN');
    $connection->query(
        'CREATE TABLE IF NOT EXISTS USUARIO (
            nombre VARCHAR(50) NOT NULL PRIMARY KEY,
            contrasena VARCHAR(255) NOT NULL,
            rol VARCHAR(15) NOT NULL
        )'
    );

    $nombre = 'admin';
    $contrasena = password_hash('admin123', PASSWORD_DEFAULT);
    $rol = 'admin';
    $statement = $connection->prepare(
        'INSERT IGNORE INTO USUARIO (nombre, contrasena, rol) VALUES (?, ?, ?)'
    );
    $statement->bind_param('sss', $nombre, $contrasena, $rol);
    $statement->execute();
    $statement->close();

    return $connection;
}
