<?php
require_once __DIR__ . '/paths.php';
require_once __DIR__ . '/database.php';

class UserService
{
    private mysqli $connection;

    public function __construct(DatabaseConnection $database, private PathManager $paths)
    {
        $this->connection = $database->connection;
    }

    public function normalizeRole(string $role): string
    {
        return strtolower(trim($role));
    }

    public function authenticate(string $username, string $password): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT cedula, nombre, contrasena, rol FROM USUARIO WHERE nombre = ? LIMIT 1'
            'SELECT cedula, nombre, contrasena, rol FROM USUARIO WHERE nombre = ? LIMIT 1'
        );
        $statement->bind_param('s', $username);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();

        if (!$user || !password_verify($password, $user['contrasena'])) {
            return null;
        }

        return [
            'username' => $user['nombre'],
            'cedula' => $user['cedula'],
            'user_id' => $this->normalizeRole($user['rol']),
        ];
    }

    public function create(string $cedula, string $username, string $password, string $role): void
    {
        $normalizedRole = $this->normalizeRole($role);

        if ($normalizedRole === 'coordinacion') {
            $result = $this->connection->query("SELECT COUNT(*) AS total FROM USUARIO WHERE rol = 'coordinacion'");
            if ((int) $result->fetch_assoc()['total'] > 0) {
                throw new RuntimeException('Ya existe un usuario coordinacion.');
            }
        }

        $statement = $this->connection->prepare(
            'INSERT INTO USUARIO (cedula, nombre, contrasena, rol) VALUES (?, ?, ?, ?)'
        );
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement->bind_param('ssss', $cedula, $username, $passwordHash, $normalizedRole);
        $statement->execute();
        $statement->close();
    }

    public function all(): array
    {
        $result = $this->connection->query('SELECT cedula, nombre, rol FROM USUARIO ORDER BY nombre');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function delete(string $cedula): void
    {
        $statement = $this->connection->prepare('DELETE FROM USUARIO WHERE cedula = ?');
        $statement->bind_param('s', $cedula);
        $statement->execute();
        $statement->close();
    }

    public function update(string $cedula, string $newUsername, string $password, string $role): void
    {
        $normalizedRole = $this->normalizeRole($role);

        if ($normalizedRole === 'coordinacion') {
            $statement = $this->connection->prepare(
                "SELECT COUNT(*) AS total FROM USUARIO WHERE rol = 'coordinacion' AND cedula <> ?"
            );
            $statement->bind_param('s', $cedula);
            $statement->execute();
            $coordinatorCount = (int) $statement->get_result()->fetch_assoc()['total'];
            $statement->close();

            if ($coordinatorCount > 0) {
                throw new RuntimeException('Ya existe otro usuario coordinacion.');
            }
        }

        if ($password === '') {
            $statement = $this->connection->prepare(
                'UPDATE USUARIO SET nombre = ?, rol = ? WHERE cedula = ?'
            );
            $statement->bind_param('sss', $newUsername, $normalizedRole, $cedula);
        } else {
            $statement = $this->connection->prepare(
                'UPDATE USUARIO SET nombre = ?, contrasena = ?, rol = ? WHERE cedula = ?'
            );
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement->bind_param('ssss', $newUsername, $passwordHash, $normalizedRole, $cedula);
        }

        $statement->execute();
        $statement->close();
    }

    public function roleOf(string $username): ?string
    {
        $statement = $this->connection->prepare('SELECT rol FROM USUARIO WHERE nombre = ? LIMIT 1');
        $statement->bind_param('s', $username);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $user ? $this->normalizeRole($user['rol']) : null;
    }

    public function roleOfCedula(string $cedula): ?string
    {
        $statement = $this->connection->prepare('SELECT rol FROM USUARIO WHERE cedula = ? LIMIT 1');
        $statement->bind_param('s', $cedula);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $user ? $this->normalizeRole($user['rol']) : null;
    }

    public function usernameOfCedula(string $cedula): ?string
    {
        $statement = $this->connection->prepare('SELECT nombre FROM USUARIO WHERE cedula = ? LIMIT 1');
        $statement->bind_param('s', $cedula);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();

        return $user['nombre'] ?? null;
    }

    public function redirectForRole(string $role): string
    {
        $base = $this->paths->url('/presentation');

        return match ($this->normalizeRole($role)) {
            'docente' => "$base/docente/index.php",
            'soporte' => "$base/soporte/BandejaDeInci/index.php",
            'coordinacion' => "$base/coordinacion/index.php",
            'dire' => "$base/direccion/index.php",
            default => "$base/login/index.php",
        };
    }
}

$userService = new UserService(new DatabaseConnection(), $paths);
