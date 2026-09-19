<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class DatabaseConnection
{
    public mysqli $connection;

    public function __construct()
    {
        $this->connection = new mysqli('localhost', 'root', '');
        $this->connection->set_charset('utf8mb4');
        $this->connection->query(
            'CREATE DATABASE IF NOT EXISTS ADMIN CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );
        $this->connection->select_db('ADMIN');
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS USUARIO (
                nombre VARCHAR(50) NOT NULL PRIMARY KEY,
                contrasena VARCHAR(255) NOT NULL,
                rol VARCHAR(15) NOT NULL
            )'
        );
    }
}
