<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (!$incidencia || $incidencia['estado'] !== 'pendiente') {
  http_response_code(404);
  exit(__t('incident_not_found'));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'aceptar') {
  $incidenciaService->assign($id, $_SESSION['cedula']);
  header('Location: ../VerIncidencias/index.php');
  exit;
}
?>
<!doctype html>
  <html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('incident_detail'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=6">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="bg-light">
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <main class="container p-4 d-flex flex-column align-items-center" style="max-width: 700px">
      <a href="index.php" class="btn btn-outline-secondary btn-sm align-self-start mb-2"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
      <h1 class="mt-3"><?= htmlspecialchars(__t('incident_detail'), ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="text-muted"><?= htmlspecialchars(__t('review_before_accept'), ENT_QUOTES, 'UTF-8') ?></p>

      <section class="card p-4 w-100 shadow-sm" id="detalle-incidencia">
        <h2 class="h3 border-bottom pb-2 mb-3"><?= htmlspecialchars(__t('incident'), ENT_QUOTES, 'UTF-8') ?> #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h2>
        <p><strong><?= htmlspecialchars(__t('incident_description'), ENT_QUOTES, 'UTF-8') ?></strong> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion']) ?></span></p>
        <p><strong><?= htmlspecialchars(__t('type'), ENT_QUOTES, 'UTF-8') ?>:</strong> <?= htmlspecialchars($incidencia['tipo']) ?></p>
        <p><strong>PC:</strong> <?= htmlspecialchars($incidencia['PC']) ?></p>
        <p><strong><?= htmlspecialchars(__t('incident_location'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($incidencia['aula'] ?? __t('no_room_associated'), ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong><?= htmlspecialchars(__t('reported_by'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($incidencia['reportada_por']) ?></p>
        <p><strong><?= htmlspecialchars(__t('incident_status'), ENT_QUOTES, 'UTF-8') ?></strong> <span class="badge bg-warning text-dark"><?= htmlspecialchars(__t('pending'), ENT_QUOTES, 'UTF-8') ?></span></p>
        <p><strong><?= htmlspecialchars(__t('incident_created_at'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($incidencia['fecha_creacion']))) ?></p>

        <section class="pt-4 border-top mt-4 text-center">
          <h3 class="h5 mb-3"><?= htmlspecialchars(__t('accept_this_incident'), ENT_QUOTES, 'UTF-8') ?></h3>
          <form method="post" class="d-inline"><input type="hidden" name="accion" value="aceptar"><button class="btn btn-success me-2" type="submit"><?= htmlspecialchars(__t('accept'), ENT_QUOTES, 'UTF-8') ?></button></form>
          <a class="btn btn-outline-secondary" href="index.php"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
        </section>
      </section>
    </main>

  </body>
</html>
