<?php
require_once __DIR__ . '/Api/api.php';
require_once __DIR__ . '/../data/database.php';
requireRole(['soporte']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $paths->url('/presentation/soporte/BandejaDeInci/index.php'));
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: ' . $paths->url('/presentation/soporte/BandejaDeInci/index.php?error=invalid'));
    exit;
}

$database = new DatabaseConnection();
$statement = $database->connection->prepare(
    "UPDATE CONFIGURACION SET estado = 'aceptada' WHERE ID_Pedido = ? AND estado = 'pendiente'"
);
$statement->bind_param('i', $id);
$statement->execute();
$statement->close();

header('Location: ' . $paths->url('/presentation/soporte/BandejaDeInci/index.php?success=configuracion_aceptada'));
exit;