<?php

require_once __DIR__ . '/database.php';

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
        'user_id' => strtolower(trim($user['rol'])),
    ];
}

function createUser(string $username, string $password, string $role): void
{
    $connection = getDatabaseConnection();

    if ($role === 'coordinacion') {
        $result = $connection->query("SELECT COUNT(*) AS total FROM USUARIO WHERE rol IN ('admin', 'coordinacion')");
        if ((int) $result->fetch_assoc()['total'] > 0) {
            $connection->close();
            throw new RuntimeException('Ya existe un usuario coordinacion.');
        }
    }

    $statement = $connection->prepare(
        'INSERT INTO USUARIO (nombre, contrasena, rol) VALUES (?, ?, ?)'
    );
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $statement->bind_param('sss', $username, $passwordHash, $role);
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

    if ($role === 'coordinacion') {
        $statement = $connection->prepare(
            "SELECT COUNT(*) AS total FROM USUARIO WHERE rol IN ('admin', 'coordinacion') AND nombre <> ?"
        );
        $statement->bind_param('s', $currentUsername);
        $statement->execute();
        $adminCount = (int) $statement->get_result()->fetch_assoc()['total'];
        $statement->close();

        if ($adminCount > 0) {
            $connection->close();
            throw new RuntimeException('Ya existe otro usuario admin.');
        }
    }

    if ($password === '') {
        $statement = $connection->prepare(
            'UPDATE USUARIO SET nombre = ?, rol = ? WHERE nombre = ?'
        );
        $statement->bind_param('sss', $newUsername, $role, $currentUsername);
    } else {
        $statement = $connection->prepare(
            'UPDATE USUARIO SET nombre = ?, contrasena = ?, rol = ? WHERE nombre = ?'
        );
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement->bind_param('ssss', $newUsername, $passwordHash, $role, $currentUsername);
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

    return $user ? strtolower(trim($user['rol'])) : null;
}

/**
 * Devuelve la URL de destino según el user_id.
 * Agregar acá nuevos roles cuando sea necesario.
 */
function getRedirectByRole(string $userId): string
{
    $base = '/proyectoAdmin/A.D.M.I.N/presentation';

    return match ($userId) {
        'docente' => "$base/docente/index.php",
        'soporte' => "$base/soporte/BandejaDeInci/index.php",
        'coordinacion', 'admin' => "$base/coordinacion/index.php",
        'dire'    => "$base/direccion/index.php",
        default   => "$base/login/index.php",
    };
}
