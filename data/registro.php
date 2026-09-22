<?php
require_once __DIR__ . '/paths.php';
require_once __DIR__ . '/database.php';

class RegistroService
{
    private mysqli $connection;

    public function __construct(DatabaseConnection $database, private PathManager $paths)
    {
        $this->connection = $database->connection;
    }

    public function create(
        string $aula,
        string $horaEntrada,
        string $horaSalida,
        string $fecha,
        string $grupo,
        string $turno,
        string $cedula,
        string $asignatura
    ): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO REGISTRO (aula, hora_entrada, hora_salida, fecha_creacion, grupo, turno, cedula, asignatura)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->bind_param(
            'ssssssss',
            $aula,
            $horaEntrada,
            $horaSalida,
            $fecha,
            $grupo,
            $turno,
            $cedula,
            $asignatura
        );
        $statement->execute();
        $statement->close();
    }
}

$registroService = new RegistroService(new DatabaseConnection(), $paths);