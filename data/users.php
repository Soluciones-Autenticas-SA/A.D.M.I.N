<?php

// Credenciales de usuarios del sistema.
// Cada entrada: 'username' => ['password' => '...', 'user_id' => '...']
$USERS = [
    'docente' => [
        'password' => 'docente123',
        'user_id'  => 'docente',
    ],
    'soporte' => [
        'password' => 'soporte123',
        'user_id'  => 'soporte',
    ],
    'admin' => [
        'password' => 'admin123',
        'user_id'  => 'admin',
    ],
    'dire' => [
        'password' => 'dire123',
        'user_id'  => 'dire',
    ],
];

/**
 * Devuelve la URL de destino según el user_id.
 * Agregar acá nuevos roles cuando sea necesario.
 */
function getRedirectByRole(string $userId): string
{
    $base = '/proyectoAdmin/A.D.M.I.N/presentation';

    return match ($userId) {
        'docente' => "$base/docente/index.php",
        'soporte' => "$base/soporte/VerIncidencias/index.php",
        'admin'   => "$base/cordinacion/index.php",
        'dire'    => "$base/direccion/index.php",
        default   => "$base/login/index.php",
    };
}
