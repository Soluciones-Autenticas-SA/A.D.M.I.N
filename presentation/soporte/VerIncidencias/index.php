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
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=6">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <section class="container p-4 pt-5 d-flex flex-column align-items-center">
      <div class="w-100 d-flex justify-content-end gap-2 flex-wrap mb-3">
        <a href="../index.php" class="btn btn-outline-secondary btn-sm"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
        <a class="btn btn-outline-danger btn-sm" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>"><?= htmlspecialchars(__t('logout'), ENT_QUOTES, 'UTF-8') ?></a>
      </div>
      <h2 class="text-center h2 mt-5 mt-md-2 mb-2"><?= htmlspecialchars(__t('assigned_incidents'), ENT_QUOTES, 'UTF-8') ?></h2>
      <p><?= htmlspecialchars(__t('assigned_incidents_intro'), ENT_QUOTES, 'UTF-8') ?></p>
    </section>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0 tabla-incidencias" id="tabla-incidencias-asignadas">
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
            <tbody>
              <?php foreach ($incidencias as $incidencia): ?>
              <tr class="fila-clickable" data-id="<?= (int) $incidencia['ID_INCIDENCIA'] ?>" style="cursor: pointer">
                <td><?= (int) $incidencia['ID_INCIDENCIA'] ?></td>
                <td class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion']) ?></td>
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
        </div>
      </section>
    </section>
    <script src="script.js"></script>
  </body>
</html>
