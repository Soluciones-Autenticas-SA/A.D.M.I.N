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
                fecha_pedido DATE NOT NULL
            )'
        );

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

        $columns = $this->connection->query("SHOW COLUMNS FROM USUARIO LIKE 'cedula'");
        if ($columns->num_rows === 0) {
            $users = $this->connection->query('SELECT COUNT(*) AS total FROM USUARIO')->fetch_assoc();
            if ((int) $users['total'] > 0) {
                throw new RuntimeException('La tabla USUARIO necesita migrarse para agregar cedula antes de usar la gestion de usuarios.');
            }

            $this->connection->query('ALTER TABLE USUARIO DROP PRIMARY KEY, ADD cedula VARCHAR(20) NOT NULL PRIMARY KEY FIRST');
            $this->connection->query('ALTER TABLE USUARIO ADD UNIQUE KEY nombre_unique (nombre)');
        }
    }
}
