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

    $result = $connection->query('SELECT COUNT(*) AS total FROM USUARIO');
    $totalUsers = (int) $result->fetch_assoc()['total'];

    

    return $connection;
}
