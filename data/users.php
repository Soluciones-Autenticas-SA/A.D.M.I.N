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
        'admin'   => "$base/cordinacion/index.php",
        'dire'    => "$base/direccion/index.php",
        default   => "$base/login/index.php",
    };
}
