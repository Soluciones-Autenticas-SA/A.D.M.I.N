<?php
require_once __DIR__ . '/paths.php';
require_once __DIR__ . '/database.php';

Class RegistroService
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
    
    public function create(string $username, string $password, string $role): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO REGISTRO(, contrasena, rol) VALUES (?, ?, ?)'
        );
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $statement->bind_param('sss', $username, $passwordHash, $normalizedRole);
        $statement->execute();
        $statement->close();
    }

}


?>