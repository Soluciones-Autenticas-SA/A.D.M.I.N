<?php
require_once __DIR__ . '/database.php';

class IncidenciaService
{
    private mysqli $connection;

    public function __construct(DatabaseConnection $database)
    {
        $this->connection = $database->connection;
    }

    private function registroJoin(): string
    {
        return 'LEFT JOIN REGISTRO r ON r.ID = ' . $this->registroIdExpression();
    }

    private function registroIdExpression(): string
    {
        return "COALESCE(
            i.registro_id,
            (SELECT r2.ID
             FROM REGISTRO r2
             WHERE r2.cedula = i.cedula
             ORDER BY r2.fecha_creacion DESC, r2.ID DESC
             LIMIT 1)
        )";
    }

    public function create(string $pc, string $responsable, string $tipo, string $descripcion, string $cedula, ?int $registroId = null): int
    {
        if ($registroId === null) {
            $statement = $this->connection->prepare(
                'INSERT INTO INCIDENCIA (PC, responsable, tipo, descripcion, cedula) VALUES (?, ?, ?, ?, ?)'
            );
            $statement->bind_param('sssss', $pc, $responsable, $tipo, $descripcion, $cedula);
        } else {
            $statement = $this->connection->prepare(
                'INSERT INTO INCIDENCIA (registro_id, PC, responsable, tipo, descripcion, cedula)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $statement->bind_param('isssss', $registroId, $pc, $responsable, $tipo, $descripcion, $cedula);
        }
        $statement->execute();
        $id = $this->connection->insert_id;
        $statement->close();

        return $id;
    }

    public function pending(): array
    {
        $result = $this->connection->query(
              "SELECT i.*, r.aula AS aula, u.nombre AS reportada_por
               FROM INCIDENCIA i
               " . $this->registroJoin() . "
               JOIN USUARIO u ON u.cedula = i.cedula
             WHERE i.estado = 'pendiente'
             ORDER BY i.fecha_creacion DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function assignedTo(string $cedula): array
    {
        $statement = $this->connection->prepare(
            "SELECT i.*, r.aula AS aula, u.nombre AS reportada_por
             FROM INCIDENCIA i
             " . $this->registroJoin() . "
             JOIN USUARIO u ON u.cedula = i.cedula
             WHERE i.soporte_cedula = ? AND i.estado = 'asignada'
             ORDER BY i.fecha_creacion DESC"
        );
        $statement->bind_param('s', $cedula);
        $statement->execute();
        $incidencias = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $incidencias;
    }

    public function resolved(): array
    {
        $result = $this->connection->query(
            "SELECT i.*, r.aula AS aula, u.nombre AS reportada_por, s.nombre AS soporte_nombre
             FROM INCIDENCIA i
             " . $this->registroJoin() . "
             JOIN USUARIO u ON u.cedula = i.cedula
             LEFT JOIN USUARIO s ON s.cedula = i.soporte_cedula
             WHERE i.estado = 'resuelta'
             ORDER BY i.fecha_solucion DESC, i.fecha_creacion DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT i.*, r.aula AS aula, u.nombre AS reportada_por, s.nombre AS soporte_nombre
             FROM INCIDENCIA i
             ' . $this->registroJoin() . '
             JOIN USUARIO u ON u.cedula = i.cedula
             LEFT JOIN USUARIO s ON s.cedula = i.soporte_cedula
             WHERE i.ID_INCIDENCIA = ? LIMIT 1'
        );
        $statement->bind_param('i', $id);
        $statement->execute();
        $incidencia = $statement->get_result()->fetch_assoc() ?: null;
        $statement->close();

        return $incidencia;
    }

    public function assign(int $id, string $cedula): void
    {
        $statement = $this->connection->prepare(
            "UPDATE INCIDENCIA SET estado = 'asignada', soporte_cedula = ?
             WHERE ID_INCIDENCIA = ? AND estado = 'pendiente'"
        );
        $statement->bind_param('si', $cedula, $id);
        $statement->execute();
        $statement->close();
    }

    public function resolve(int $id, string $description, string $date, string $time, string $cedula): void
    {
        $date = str_replace('/', '-', $date);
        $statement = $this->connection->prepare(
            "UPDATE INCIDENCIA SET estado = 'resuelta', descripcion_solucion = ?,
             fecha_solucion = ?, hora_solucion = ?
             WHERE ID_INCIDENCIA = ? AND soporte_cedula = ?"
        );
        $statement->bind_param('sssis', $description, $date, $time, $id, $cedula);
        $statement->execute();
        $statement->close();
    }

    public function delete(int $id, string $cedula): void
    {
        $statement = $this->connection->prepare(
            'DELETE FROM INCIDENCIA WHERE ID_INCIDENCIA = ? AND soporte_cedula = ?'
        );
        $statement->bind_param('is', $id, $cedula);
        $statement->execute();
        $statement->close();
    }
}

$incidenciaService = new IncidenciaService(new DatabaseConnection());