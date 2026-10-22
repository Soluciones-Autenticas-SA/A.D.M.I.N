<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
require_once __DIR__ . '/../../../data/database.php';
requireRole(['soporte']);
$incidencias = $incidenciaService->pending();
$database = new DatabaseConnection();
$configuraciones = $database->connection->query(
  "SELECT ID_Pedido, aula, descripcion, fecha_pedido, estado
   FROM CONFIGURACION
   WHERE estado = 'pendiente'
  ORDER BY fecha_pedido DESC, ID_Pedido DESC"
)->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('incident_queue'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=6">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <div class="page-header container p-4 d-flex flex-column align-items-center">
      <p class="mt-5 mb-2"><?= htmlspecialchars(__t('welcome_user'), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars((string) ($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
      <h2 class="mt-4 md:mt-2"><?= htmlspecialchars(__t('incident_queue'), ENT_QUOTES, 'UTF-8') ?></h2>
      <p><?= htmlspecialchars(__t('pending_incidents'), ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <section class="position-absolute top-0 end-0 mt-3 me-3">
      <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3"><?= htmlspecialchars(__t('back_to_menu'), ENT_QUOTES, 'UTF-8') ?></a>
    </section>
    <section class="panel-tabla container">
      <section class="card p-3 shadow-sm">
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0 tabla-incidencias" id="tabla-incidencias">
            <colgroup>
              <col style="width: 8%">
              <col style="width: 38%">
              <col style="width: 18%">
              <col style="width: 14%">
              <col style="width: 22%">
            </colgroup>
            <thead>
              <tr>
                <th>ID</th>
                <th><?= htmlspecialchars(__t('description'), ENT_QUOTES, 'UTF-8') ?></th>
                <th><?= htmlspecialchars(__t('location'), ENT_QUOTES, 'UTF-8') ?></th>
                <th><?= htmlspecialchars(__t('status'), ENT_QUOTES, 'UTF-8') ?></th>
                <th class="text-end"><?= htmlspecialchars(__t('actions'), ENT_QUOTES, 'UTF-8') ?></th>
              </tr>
            </thead>
            <tbody id="cuerpo-tabla">
              <?php foreach ($incidencias as $incidencia): ?>
              <tr class="fila-clickable" data-id="<?= (int) $incidencia['ID_INCIDENCIA'] ?>" style="cursor: pointer">
                <td><?= (int) $incidencia['ID_INCIDENCIA'] ?></td>
                <td class="descripcion-contenido"><?= htmlspecialchars($incidencia['descripcion']) ?></td>
                <td><?= htmlspecialchars($incidencia['aula'] ?? 'No asociado a un salón') ?></td>
                <td><span class="badge bg-warning text-dark"><?= htmlspecialchars(__t('pending'), ENT_QUOTES, 'UTF-8') ?></span></td>
                <td class="text-end">
                  <button class="btn btn-outline-info btn-sm"><?= htmlspecialchars(__t('details'), ENT_QUOTES, 'UTF-8') ?></button>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$incidencias): ?><tr><td colspan="5" class="text-center text-muted"><?= htmlspecialchars(__t('no_pending_incidents'), ENT_QUOTES, 'UTF-8') ?></td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </section>

    <nav aria-label="<?= htmlspecialchars(__t('pagination_results'), ENT_QUOTES, 'UTF-8') ?>">
      <ul id="pagination-container" class="pagination pagination-sm justify-content-center px-2 px-md-0 mt-3"></ul>
    </nav>

    <div class="page-header container p-4 d-flex flex-column align-items-center">
      <h2 class="mt-4"><?= htmlspecialchars(__t('service_requests'), ENT_QUOTES, 'UTF-8') ?></h2>
      <p><?= htmlspecialchars(__t('requests_from_service'), ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <section class="panel-tabla container">
      <section class="card p-3 shadow-sm">
         <?php if (($_GET['success'] ?? '') === 'configuracion_aceptada'): ?><div class="alert alert-success"><?= htmlspecialchars(__t('request_accepted'), ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <table class="table table-striped table-hover mb-0" id="tabla-configuraciones">
          <thead>
            <tr>
              <th>ID</th>
              <th><?= htmlspecialchars(__t('room'), ENT_QUOTES, 'UTF-8') ?></th>
              <th><?= htmlspecialchars(__t('description'), ENT_QUOTES, 'UTF-8') ?></th>
              <th><?= htmlspecialchars(__t('date'), ENT_QUOTES, 'UTF-8') ?></th>
              <th class="text-end"><?= htmlspecialchars(__t('actions'), ENT_QUOTES, 'UTF-8') ?></th>
            </tr>
          </thead>
          <tbody id="cuerpo-configuraciones">
            <?php foreach ($configuraciones as $configuracion): ?>
            <tr class="fila-configuracion" data-id="<?= (int) $configuracion['ID_Pedido'] ?>" style="cursor: pointer">
              <td><?= (int) $configuracion['ID_Pedido'] ?></td>
              <td><?= htmlspecialchars($configuracion['aula']) ?></td>
              <td class="descripcion-contenido"><?= htmlspecialchars($configuracion['descripcion']) ?></td>
              <td><?= htmlspecialchars(date('d/m/Y', strtotime($configuracion['fecha_pedido']))) ?></td>
              <td class="text-end">
                <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                  <button class="btn btn-outline-info btn-sm" type="button"><?= htmlspecialchars(__t('details'), ENT_QUOTES, 'UTF-8') ?></button>
                  <form action="../../../business/aceptar_configuracion.php" method="post" class="d-inline m-0">
                    <input type="hidden" name="id" value="<?= (int) $configuracion['ID_Pedido'] ?>">
                    <button class="btn btn-success btn-sm" type="submit"><?= htmlspecialchars(__t('accept'), ENT_QUOTES, 'UTF-8') ?></button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$configuraciones): ?><tr><td colspan="5" class="text-center text-muted"><?= htmlspecialchars(__t('no_service_requests'), ENT_QUOTES, 'UTF-8') ?></td></tr><?php endif; ?>
          </tbody>
        </table>
      </section>
    </section>
    <nav aria-label="<?= htmlspecialchars(__t('pagination_service_requests'), ENT_QUOTES, 'UTF-8') ?>">
      <ul id="pagination-configuraciones" class="pagination pagination-sm justify-content-center px-2 px-md-0 mt-3"></ul>
    </nav>
    <script>
      const TRADUCCIONES_PAGINACION = <?= json_encode([
          'anterior' => __t('previous'),
          'siguiente' => __t('next'),
      ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="script.js"></script>
  </body>
</html>
