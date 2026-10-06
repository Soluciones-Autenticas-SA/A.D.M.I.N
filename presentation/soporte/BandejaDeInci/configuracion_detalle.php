<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/database.php';
requireRole(['soporte']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$configuracion = null;
if ($id) {
  $database = new DatabaseConnection();
  $statement = $database->connection->prepare(
    'SELECT ID_Pedido, aula, descripcion, fecha_pedido, estado FROM CONFIGURACION WHERE ID_Pedido = ? LIMIT 1'
  );
  $statement->bind_param('i', $id);
  $statement->execute();
  $configuracion = $statement->get_result()->fetch_assoc() ?: null;
  $statement->close();
}

if (!$configuracion) {
  http_response_code(404);
  exit('Solicitud de servicio no encontrada.');
}
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detalle de solicitud de servicio</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="bg-light">
    <main class="container p-4" style="max-width: 700px">
      <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">Volver a la bandeja</a>
      <section class="card p-4 shadow-sm">
        <h1 class="h3 border-bottom pb-2 mb-3">Solicitud de servicio #<?= (int) $configuracion['ID_Pedido'] ?></h1>
        <p><strong>Salón:</strong> <?= htmlspecialchars($configuracion['aula']) ?></p>
        <p><strong>Fecha solicitada:</strong> <?= htmlspecialchars(date('d/m/Y', strtotime($configuracion['fecha_pedido']))) ?></p>
        <p><strong>Estado:</strong> <?= htmlspecialchars($configuracion['estado']) ?></p>
        <p class="mb-0"><strong>Descripción:</strong> <?= htmlspecialchars($configuracion['descripcion']) ?></p>
        <?php if ($configuracion['estado'] === 'pendiente'): ?>
        <form action="../../../business/aceptar_configuracion.php" method="post" class="mt-4">
          <input type="hidden" name="id" value="<?= (int) $configuracion['ID_Pedido'] ?>">
          <button class="btn btn-success" type="submit">Aceptar solicitud</button>
        </form>
        <?php endif; ?>
      </section>
    </main>
  </body>
</html>
