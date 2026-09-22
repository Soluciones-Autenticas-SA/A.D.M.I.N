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
                nombre VARCHAR(50) NOT NULL,
                contrasena VARCHAR(255) NOT NULL,
                rol VARCHAR(15) NOT NULL,
                cedula VARCHAR(8) NOT NULL PRIMARY KEY
            )'
        );
        $column = $this->connection->query(
            "SELECT COUNT(*) AS total
             FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'USUARIO' AND COLUMN_NAME = 'cedula'"
        )->fetch_assoc();
        if ((int) $column['total'] === 0) {
            $this->connection->query('ALTER TABLE USUARIO ADD cedula VARCHAR(8) NULL UNIQUE');
        }
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS REGISTRO (
                ID INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
                aula VARCHAR(25) NOT NULL,
                hora_entrada TIME NOT NULL,
                hora_salida TIME NOT NULL,
                fecha_creacion DATE NOT NULL,
                grupo VARCHAR(10) NOT NULL,
                turno VARCHAR(15) NOT NULL,
                cedula VARCHAR(8) NOT NULL,
                asignatura VARCHAR(40) NOT NULL,
                FOREIGN KEY (cedula) REFERENCES USUARIO(cedula)
            )'
        );
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS CONFIGURACION (
                ID_Pedido INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
                aula VARCHAR(25) NOT NULL,
                descripcion VARCHAR(255) NOT NULL,
                fecha_pedido DATE NOT NULL
            )'
        );
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS INCIDENCIA (
                ID INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
                ID_Registro INT NOT NULL,
                PC VARCHAR(5) NOT NULL,
                responsable VARCHAR(20) NOT NULL,
                tipo VARCHAR(40) NOT NULL,
                descripcion VARCHAR(255) NOT NULL,
                descripcion_solucion VARCHAR(255) NOT NULL,
                fecha_solucion DATE NOT NULL,
                hora_solucion TIME NOT NULL,
                cedula VARCHAR(8) NOT NULL,
                FOREIGN KEY (cedula) REFERENCES USUARIO(cedula),
                FOREIGN KEY (ID_Registro) REFERENCES REGISTRO(ID)
            )'
        );
    }
}
