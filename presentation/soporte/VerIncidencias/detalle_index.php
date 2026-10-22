<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (!$incidencia || $incidencia['soporte_cedula'] !== $_SESSION['cedula']) {
  http_response_code(404);
  exit(__t('incident_not_found'));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $accion = $_POST['accion'] ?? '';
  if ($accion === 'eliminar') {
    $incidenciaService->delete($id, $_SESSION['cedula']);
    header('Location: index.php');
    exit;
  }
  if ($accion === 'resolver') {
    $incidenciaService->resolve(
      $id,
      trim($_POST['descripcion'] ?? ''),
      $_POST['fecha'] ?? '',
      $_POST['hora'] ?? '',
      $_SESSION['cedula']
    );
    header('Location: detalle_index.php?id=' . $id);
    exit;
  }
}
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('incident_details'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=6">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <section class="container p-4 d-flex flex-column align-items-center">
      <h1 class="text-center h2 mt-5 mt-md-2 mb-2"><?= htmlspecialchars(__t('incident_details'), ENT_QUOTES, 'UTF-8') ?></h1>
      <p><?= htmlspecialchars(__t('review_incident'), ENT_QUOTES, 'UTF-8') ?></p>

      <section class="position-absolute top-0 end-0 mt-3 me-3">
        <a href="../VerIncidencias/index.php" class="btn btn-outline-secondary btn-sm mb-3"><?= htmlspecialchars(__t('back'), ENT_QUOTES, 'UTF-8') ?></a>
      </section>
    </section>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
        <h2><?= htmlspecialchars(__t('incident'), ENT_QUOTES, 'UTF-8') ?> #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h2>
        <p><strong><?= htmlspecialchars(__t('incident_description'), ENT_QUOTES, 'UTF-8') ?></strong> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion']) ?></span></p>
        <p><strong><?= htmlspecialchars(__t('incident_location'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($incidencia['aula'] ?? __t('no_room_associated'), ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong><?= htmlspecialchars(__t('incident_status'), ENT_QUOTES, 'UTF-8') ?></strong> <span class="badge <?= $incidencia['estado'] === 'resuelta' ? 'bg-success' : 'bg-primary' ?>"><?= htmlspecialchars(__t($incidencia['estado'] === 'resuelta' ? 'resolved' : 'assigned'), ENT_QUOTES, 'UTF-8') ?></span></p>
        <p><strong><?= htmlspecialchars(__t('incident_created_at'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($incidencia['fecha_creacion']))) ?></p>
        <p><strong><?= htmlspecialchars(__t('reported_by'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($incidencia['reportada_por']) ?></p>
        <?php if ($incidencia['descripcion_solucion']): ?><p><strong><?= htmlspecialchars(__t('solution'), ENT_QUOTES, 'UTF-8') ?></strong> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion_solucion']) ?></span></p><?php endif; ?>
      </section>
      <section class="container mt-3 d-flex justify-content-end">
        <?php if ($incidencia['estado'] !== 'resuelta'): ?><a class="btn btn-outline-primary mt-3" href="FormIncidencias/index.php?id=<?= (int) $id ?>"><?= htmlspecialchars(__t('mark_as_resolved'), ENT_QUOTES, 'UTF-8') ?></a><?php endif; ?>
        <form method="post" class="d-inline" id="form-eliminar"><input type="hidden" name="accion" value="eliminar"><button class="btn btn-outline-danger mt-3 ms-2" type="button" id="btn-eliminar"><?= htmlspecialchars(__t('delete'), ENT_QUOTES, 'UTF-8') ?></button></form>
      </section>
    </section>

    <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold"><?= htmlspecialchars(__t('delete_incident'), ENT_QUOTES, 'UTF-8') ?></h5>
          </div>
          <div class="modal-body">
            <p class="mb-0"><?= htmlspecialchars(__t('delete_incident_confirm'), ENT_QUOTES, 'UTF-8') ?></p>
          </div>
          <div class="modal-footer border-0 d-flex justify-content-between pt-3">
            <button type="button" class="btn btn-danger" id="btnConfirmar"><?= htmlspecialchars(__t('confirm'), ENT_QUOTES, 'UTF-8') ?></button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnCancelar"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
          </div>
        </div>
      </div>
    </div>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="detalle_script.js"></script>
  </body>
</html>
