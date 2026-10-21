<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte', 'dire', 'coordinacion']);
$incidencias = $incidenciaService->resolved();
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('resolved_incidents_heading'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=6">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <section class="position-absolute top-0 end-0 mt-2 me-4">
      <a class="btn btn-outline-secondary btn-sm mb-3" id="volver-menu"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
    </section>
    <section
      id="incidencias-info"
      class="card w-75 mt-5 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-4 bg-light border border-secondary mx-auto"
    >
      <h1><?= htmlspecialchars(__t('resolved_incidents_heading'), ENT_QUOTES, 'UTF-8') ?></h1>
      <p><?= htmlspecialchars(__t('resolved_incidents_intro'), ENT_QUOTES, 'UTF-8') ?></p>

      <?php foreach ($incidencias as $incidencia): ?>
      <a href="detalle_index.php?id=<?= (int) $incidencia['ID_INCIDENCIA'] ?>" class="card tarjeta-incidencia w-100 mt-4 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-3 bg-light border border-secondary text-decoration-none text-dark" style="margin-left: 1px; margin-right: 10px">
        <div class="card-body d-flex flex-column align-items-start p-3">
          <h5 class="card-title">Incidencia #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h5>
          <p class="card-text"><?= htmlspecialchars(__t('incident_description'), ENT_QUOTES, 'UTF-8') ?> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion']) ?></span></p>
          <p class="card-text"><?= htmlspecialchars(__t('incident_location'), ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($incidencia['aula'] ?? __t('not_associated_room'), ENT_QUOTES, 'UTF-8') ?></p>
          <p class="card-text mb-0"><?= htmlspecialchars(__t('solution'), ENT_QUOTES, 'UTF-8') ?> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion_solucion']) ?></span></p>
        </div>
      </a>
      <?php endforeach; ?>
      <?php if (!$incidencias): ?><p class="text-muted mt-3"><?= htmlspecialchars(__t('no_resolved_incidents'), ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    </section>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <!-- user_id embebido para que el JS pueda redirigir al menú correcto -->
    <script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>
    <script src="script.js"></script>
  </body>
</html>
