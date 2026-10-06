<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (!$incidencia || $incidencia['soporte_cedula'] !== $_SESSION['cedula']) {
  http_response_code(404);
  exit('Incidencia no encontrada.');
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
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detalles</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <section class="container p-4 d-flex flex-column align-items-center">
      <h1 class="text-center h2 mt-5 mt-md-2 mb-2">Detalles de Incidencia</h1>
      <p>Revisa los datos de la incidencia y elige una acción.</p>

      <section class="position-absolute top-0 end-0 mt-3 me-3">
        <a href="../VerIncidencias/index.php" class="btn btn-outline-secondary btn-sm mb-3">Volver</a>
      </section>
    </section>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
        <h2>Incidencia #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h2>
        <p><strong>Descripción:</strong> <?= htmlspecialchars($incidencia['descripcion']) ?></p>
        <p><strong>Lugar:</strong> <?= htmlspecialchars($incidencia['aula'] ?? 'No asociado a un salón') ?></p>
        <p><strong>Estado:</strong> <span class="badge bg-success"><?= htmlspecialchars($incidencia['estado']) ?></span></p>
        <p><strong>Fecha de creación:</strong> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($incidencia['fecha_creacion']))) ?></p>
        <p><strong>Reportada por:</strong> <?= htmlspecialchars($incidencia['reportada_por']) ?></p>
        <?php if ($incidencia['descripcion_solucion']): ?><p><strong>Solución:</strong> <?= htmlspecialchars($incidencia['descripcion_solucion']) ?></p><?php endif; ?>
      </section>
      <section class="container mt-3 d-flex justify-content-end">
        <?php if ($incidencia['estado'] !== 'resuelta'): ?><a class="btn btn-outline-primary mt-3" href="FormIncidencias/index.php?id=<?= (int) $id ?>">Marcar como Resuelta</a><?php endif; ?>
        <form method="post" class="d-inline" id="form-eliminar"><input type="hidden" name="accion" value="eliminar"><button class="btn btn-outline-danger mt-3 ms-2" type="button" id="btn-eliminar">Eliminar</button></form>
      </section>
    </section>

    <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold">¿Eliminar incidencia?</h5>
          </div>
          <div class="modal-body">
            <p class="mb-0">Esta a punto de eliminar la incidencia. ¿Estás seguro?</p>
          </div>
          <div class="modal-footer border-0 d-flex justify-content-between pt-3">
            <button type="button" class="btn btn-danger" id="btnConfirmar">Confirmar</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnCancelar">Cancelar</button>
          </div>
        </div>
      </div>
    </div>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="detalle_script.js"></script>
  </body>
</html>
