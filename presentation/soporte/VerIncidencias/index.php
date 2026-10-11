<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte']);
$incidencias = $incidenciaService->assignedTo($_SESSION['cedula']);
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('assigned_incidents'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <section class="container p-4 d-flex flex-column align-items-center">
      <h2 class="text-center h2 mt-5 mt-md-2 mb-2"><?= htmlspecialchars(__t('assigned_incidents'), ENT_QUOTES, 'UTF-8') ?></h2>
      <p><?= htmlspecialchars(__t('assigned_incidents_intro'), ENT_QUOTES, 'UTF-8') ?></p>

      <section class="position-absolute top-0 end-0 mt-3 me-3">
        <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
      </section>
      <section class="position-absolute top-0 start-0 mt-3 ms-3">
        <a class="btn btn-outline-danger mb-3" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>"><?= htmlspecialchars(__t('logout'), ENT_QUOTES, 'UTF-8') ?></a>
      </section>
    </section>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
        <table class="table table-striped table-hover mb-0" id="tabla-incidencias-asignadas">
          <thead>
            <tr>
              <th>ID</th>
              <th><?= htmlspecialchars(__t('description'), ENT_QUOTES, 'UTF-8') ?></th>
              <th><?= htmlspecialchars(__t('location'), ENT_QUOTES, 'UTF-8') ?></th>
              <th><?= htmlspecialchars(__t('status'), ENT_QUOTES, 'UTF-8') ?></th>
              <th class="text-end"><?= htmlspecialchars(__t('actions'), ENT_QUOTES, 'UTF-8') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($incidencias as $incidencia): ?>
            <tr class="fila-clickable" data-id="<?= (int) $incidencia['ID_INCIDENCIA'] ?>" style="cursor: pointer">
              <td><?= (int) $incidencia['ID_INCIDENCIA'] ?></td>
              <td><?= htmlspecialchars($incidencia['descripcion']) ?></td>
              <td><?= htmlspecialchars($incidencia['aula'] ?? __t('no_room_associated'), ENT_QUOTES, 'UTF-8') ?></td>
              <td><span class="badge <?= $incidencia['estado'] === 'resuelta' ? 'bg-success' : 'bg-primary' ?>"><?= htmlspecialchars(__t($incidencia['estado'] === 'resuelta' ? 'resolved' : 'pending'), ENT_QUOTES, 'UTF-8') ?></span></td>
              <td class="text-end">
                <button class="btn btn-outline-info btn-sm"><?= htmlspecialchars(__t('details'), ENT_QUOTES, 'UTF-8') ?></button>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$incidencias): ?><tr><td colspan="5" class="text-center text-muted"><?= htmlspecialchars(__t('no_assigned_incidents'), ENT_QUOTES, 'UTF-8') ?></td></tr><?php endif; ?>
          </tbody>
        </table>
      </section>
    </section>
    <script src="script.js"></script>
  </body>
</html>
