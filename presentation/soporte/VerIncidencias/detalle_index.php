<?php require_once __DIR__ . '/../../../business/guard.php'; ?>
<!doctype html>
<html lang="en">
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
      <p>Información detallada de la incidencia seleccionada.</p>

      <section class="position-absolute top-0 end-0 mt-3 me-3">
        <a href="../VerIncidencias/index.php" class="btn btn-outline-secondary mb-3">Volver a Ver Incidencias</a>
      </section>
    </section>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
        <h2>Incidencia #1</h2>
        <p><strong>Descripción:</strong> Incidencia de ejemplo 1</p>
        <p><strong>Estado:</strong><span class="badge bg-success">Asignada</span></p>
        <p><strong>Fecha de creación:</strong> 2024-06-01</p>
        <p><strong>Asignada a:</strong> Juan Pérez</p>
      </section>
      <section class="container mt-3 d-flex justify-content-end">
        <button class="btn btn-outline-primary mt-3" id="btn-resuelto">Marcar como Resuelta</button>
        <button class="btn btn-outline-danger mt-3 ms-2" id="btn-eliminar">Eliminar</button>
      </section>
    </section>

    <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold text-success">¿Confirmar acción?</h5>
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
