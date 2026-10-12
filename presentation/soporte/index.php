<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['soporte', 'coordinacion']);
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('welcome_support'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <?php require __DIR__ . '/../selector_idioma.php'; ?>
    <div class="w-100 position-relative" style="max-width: 600px; padding: 15px">
      <header class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <h1 class="m-0 flex-grow-1"><?= htmlspecialchars(__t('welcome_user'), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars((string) ($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="d-flex flex-wrap gap-2">
          <?php if (($_SESSION['user_id'] ?? '') === 'coordinacion'): ?>
            <a class="btn btn-outline-primary btn-sm" href="../coordinacion/index.php"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
          <?php endif; ?>
          <a class="btn btn-outline-danger btn-sm" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>"><?= htmlspecialchars(__t('logout'), ENT_QUOTES, 'UTF-8') ?></a>
        </div>
      </header>

      <section class="card p-4 shadow-sm">
        <h2 class="mb-4"><?= htmlspecialchars(__t('selection_panel'), ENT_QUOTES, 'UTF-8') ?></h2>
        <div class="d-flex flex-column gap-3">
          <div>
            <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('incident_management'), ENT_QUOTES, 'UTF-8') ?></h4>
            <a href="BandejaDeInci/index.php" class="btn btn-secondary w-100 mt-1" id="IngresarBandeja"><?= htmlspecialchars(__t('enter'), ENT_QUOTES, 'UTF-8') ?></a>
          </div>
          <div class="mt-2">
            <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('assigned_incidents'), ENT_QUOTES, 'UTF-8') ?></h4>
            <a href="VerIncidencias/index.php" class="btn btn-secondary w-100 mt-1" id="VerIncidencias"><?= htmlspecialchars(__t('view'), ENT_QUOTES, 'UTF-8') ?></a>
          </div>
          <div class="mt-2">
            <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('incident_information'), ENT_QUOTES, 'UTF-8') ?></h4>
            <a href="InfoIncidencias/index.php" class="btn btn-secondary w-100 mt-1" id="Ver"><?= htmlspecialchars(__t('view'), ENT_QUOTES, 'UTF-8') ?></a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
