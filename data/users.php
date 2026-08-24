<?php
require_once __DIR__ . '/paths.php';

require_once __DIR__ . '/database.php';

function rol(string $role): string
{
    return strtolower(trim($role));
}

function authenticateUser(string $username, string $password): ?array
{
    $connection = getDatabaseConnection();
    $statement = $connection->prepare(
        'SELECT nombre, contrasena, rol FROM USUARIO WHERE nombre = ? LIMIT 1'
    );
    $statement->bind_param('s', $username);
    $statement->execute();
    $user = $statement->get_result()->fetch_assoc();
    $statement->close();
    $connection->close();

    if (!$user || !password_verify($password, $user['contrasena'])) {
        return null;
    }

    return [
        'username' => $user['nombre'],
        'user_id' => rol($user['rol']),
    ];
}

function createUser(string $username, string $password, string $role): void
{
    $connection = getDatabaseConnection();

    $normalizedRole = rol($role);

    if ($normalizedRole === 'coordinacion') {
        $result = $connection->query("SELECT COUNT(*) AS total FROM USUARIO WHERE rol = 'coordinacion'");
        if ((int) $result->fetch_assoc()['total'] > 0) {
            $connection->close();
            throw new RuntimeException('Ya existe un usuario coordinacion.');
        }
    }

    $statement = $connection->prepare(
        'INSERT INTO USUARIO (nombre, contrasena, rol) VALUES (?, ?, ?)'
    );
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $statement->bind_param('sss', $username, $passwordHash, $normalizedRole);
    $statement->execute();
    $statement->close();
    $connection->close();
}

function getUsers(): array
{
    $connection = getDatabaseConnection();
    $result = $connection->query('SELECT nombre, rol FROM USUARIO ORDER BY nombre');
    $users = $result->fetch_all(MYSQLI_ASSOC);
    $connection->close();

    return $users;
}

function deleteUser(string $username): void
{
    $connection = getDatabaseConnection();
    $statement = $connection->prepare('DELETE FROM USUARIO WHERE nombre = ?');
    $statement->bind_param('s', $username);
    $statement->execute();
    $statement->close();
    $connection->close();
}

function updateUser(string $currentUsername, string $newUsername, string $password, string $role): void
{
    $connection = getDatabaseConnection();

    $normalizedRole = rol($role);

    if ($normalizedRole === 'coordinacion') {
        $statement = $connection->prepare(
            "SELECT COUNT(*) AS total FROM USUARIO WHERE rol = 'coordinacion' AND nombre <> ?"
        );
        $statement->bind_param('s', $currentUsername);
        $statement->execute();
        $coordinadorCount = (int) $statement->get_result()->fetch_assoc()['total'];
        $statement->close();

        if ($coordinadorCount > 0) {
            $connection->close();
            throw new RuntimeException('Ya existe otro usuario coordinacion.');
        }
    }

    if ($password === '') {
        $statement = $connection->prepare(
            'UPDATE USUARIO SET nombre = ?, rol = ? WHERE nombre = ?'
        );
        $statement->bind_param('sss', $newUsername, $normalizedRole, $currentUsername);
    } else {
        $statement = $connection->prepare(
            'UPDATE USUARIO SET nombre = ?, contrasena = ?, rol = ? WHERE nombre = ?'
        );
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement->bind_param('ssss', $newUsername, $passwordHash, $normalizedRole, $currentUsername);
    }

    $statement->execute();
    $statement->close();
    $connection->close();
}

function getUserRole(string $username): ?string
{
    $connection = getDatabaseConnection();
    $statement = $connection->prepare('SELECT rol FROM USUARIO WHERE nombre = ? LIMIT 1');
    $statement->bind_param('s', $username);
    $statement->execute();
    $user = $statement->get_result()->fetch_assoc();
    $statement->close();
    $connection->close();

    return $user ? rol($user['rol']) : null;
}

/**
 * Devuelve la URL de destino según el user_id.
 * Agregar acá nuevos roles cuando sea necesario.
 */
function getRedirectByRole(string $userId): string
{
    $base = appUrl('/presentation');

    $normalizedUserId = rol($userId);

    return match ($normalizedUserId) {
        'docente' => "$base/docente/index.php",
        'soporte' => "$base/soporte/BandejaDeInci/index.php",
        'coordinacion' => "$base/coordinacion/index.php",
        'dire' => "$base/direccion/index.php",
        default => "$base/login/index.php",
    };
}
