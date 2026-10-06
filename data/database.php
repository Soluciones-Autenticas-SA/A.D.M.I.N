<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class DatabaseConnection
{
    public mysqli $connection;

    public function __construct()
    {
        $this->connection = new mysqli('127.0.0.1', 'root', 'shirone');
        $this->connection->set_charset('utf8mb4');
        $this->connection->query(
            'CREATE DATABASE IF NOT EXISTS ADMIN CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );
        $this->connection->select_db('ADMIN');
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS USUARIO (
                cedula VARCHAR(20) NOT NULL PRIMARY KEY,
                nombre VARCHAR(50) NOT NULL UNIQUE,
                contrasena VARCHAR(255) NOT NULL,
                rol VARCHAR(15) NOT NULL
            )'
        );
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS REGISTRO (
                ID INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
                aula VARCHAR(25) NOT NULL,
                hora_entrada TIME NOT NULL,
                hora_salida TIME NOT NULL,
                fecha_creacion DATE NOT NULL,
                grupo VARCHAR(10) NOT NULL,
                turno VARCHAR(15) NOT NULL,
                cedula VARCHAR(20) NOT NULL,
                asignatura VARCHAR(40) NOT NULL,
                FOREIGN KEY (cedula) REFERENCES USUARIO(cedula)
            )'
        );
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS CONFIGURACION (
                ID_Pedido INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
                aula VARCHAR(25) NOT NULL,
                descripcion VARCHAR(255) NOT NULL,
                fecha_pedido DATE NOT NULL,
                estado VARCHAR(15) NOT NULL DEFAULT "pendiente",
                cedula VARCHAR(20) NULL,
                notificacion_leida TINYINT(1) NOT NULL DEFAULT 0
            )'
        );
        $configColumns = $this->connection->query('SHOW COLUMNS FROM CONFIGURACION LIKE "estado"');
        if ($configColumns->num_rows === 0) {
            $this->connection->query(
                'ALTER TABLE CONFIGURACION ADD COLUMN estado VARCHAR(15) NOT NULL DEFAULT "pendiente"'
            );
        }
        $configOwnerColumns = $this->connection->query('SHOW COLUMNS FROM CONFIGURACION LIKE "cedula"');
        if ($configOwnerColumns->num_rows === 0) {
            $this->connection->query('ALTER TABLE CONFIGURACION ADD COLUMN cedula VARCHAR(20) NULL');
        }
        $configReadColumns = $this->connection->query('SHOW COLUMNS FROM CONFIGURACION LIKE "notificacion_leida"');
        if ($configReadColumns->num_rows === 0) {
            $this->connection->query(
                'ALTER TABLE CONFIGURACION ADD COLUMN notificacion_leida TINYINT(1) NOT NULL DEFAULT 0'
            );
        }
        $this->connection->query(
            'CREATE TABLE IF NOT EXISTS INCIDENCIA (
                ID_INCIDENCIA INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
                registro_id INT NULL,
                PC VARCHAR(5) NOT NULL,
                responsable VARCHAR(50) NOT NULL,
                tipo VARCHAR(40) NOT NULL,
                descripcion VARCHAR(255) NOT NULL,
                descripcion_solucion VARCHAR(255) NULL,
                fecha_solucion DATE NULL,
                hora_solucion TIME NULL,
                cedula VARCHAR(20) NOT NULL,
                estado VARCHAR(15) NOT NULL DEFAULT "pendiente",
                soporte_cedula VARCHAR(20) NULL,
                fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (registro_id) REFERENCES REGISTRO(ID) ON DELETE SET NULL,
                FOREIGN KEY (cedula) REFERENCES USUARIO(cedula),
                FOREIGN KEY (soporte_cedula) REFERENCES USUARIO(cedula)
            )'
        );

    }
}
