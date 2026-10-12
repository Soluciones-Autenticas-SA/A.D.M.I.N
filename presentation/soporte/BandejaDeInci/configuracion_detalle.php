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
  exit(__t('service_request_not_found'));
}
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('service_request_detail'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="bg-light">
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <main class="container p-4" style="max-width: 700px">
      <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3"><?= htmlspecialchars(__t('back_to_queue'), ENT_QUOTES, 'UTF-8') ?></a>
      <section class="card p-4 shadow-sm">
        <h1 class="h3 border-bottom pb-2 mb-3"><?= htmlspecialchars(__t('service_request'), ENT_QUOTES, 'UTF-8') ?> #<?= (int) $configuracion['ID_Pedido'] ?></h1>
        <p><strong><?= htmlspecialchars(__t('requested_room'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($configuracion['aula']) ?></p>
        <p><strong><?= htmlspecialchars(__t('requested_date'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars(date('d/m/Y', strtotime($configuracion['fecha_pedido']))) ?></p>
        <p><strong><?= htmlspecialchars(__t('request_status'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars(__t(match ($configuracion['estado']) {
          'pendiente' => 'pending',
          'aceptada' => 'accepted',
          default => $configuracion['estado'],
        }), ENT_QUOTES, 'UTF-8') ?></p>
        <p class="mb-0"><strong><?= htmlspecialchars(__t('incident_description'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($configuracion['descripcion']) ?></p>
        <?php if ($configuracion['estado'] === 'pendiente'): ?>
        <form action="../../../business/aceptar_configuracion.php" method="post" class="mt-4">
          <input type="hidden" name="id" value="<?= (int) $configuracion['ID_Pedido'] ?>">
          <button class="btn btn-success" type="submit"><?= htmlspecialchars(__t('accept_request'), ENT_QUOTES, 'UTF-8') ?></button>
        </form>
        <?php endif; ?>
      </section>
    </main>
  </body>
</html>
