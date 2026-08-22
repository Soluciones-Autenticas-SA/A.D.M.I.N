<?php require_once __DIR__ . '/../../../business/guard.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detalle</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="bg-light">
    <main class="container p-4 d-flex flex-column align-items-center" style="max-width: 700px">
      <a href="index.php" class="btn btn-outline-secondary btn-sm align-self-start mb-2">&lsaquo; Volver a Bandeja</a>
      <h1 class="mt-3">Detalle de Incidencia</h1>
      <p class="text-muted">Información detallada de la incidencia seleccionada.</p>

      <section class="card p-4 w-100 shadow-sm" id="detalle-incidencia">
        <h2 class="h3 border-bottom pb-2 mb-3">Incidencia #1</h2>
        <p><strong>Descripción:</strong> Incidencia de ejemplo 1</p>
        <p><strong>Estado:</strong> <span class="badge bg-warning text-dark">Pendiente</span></p>
        <p><strong>Fecha de creación:</strong> 2026-06-01</p>

        <section class="pt-4 border-top mt-4 text-center">
          <h3 class="h5 mb-3">¿Desea aceptarla?</h3>
          <button class="btn btn-success me-2" id="btnAceptar">Aceptar</button>
          <button class="btn btn-danger" id="btnRechazar">Rechazar</button>
        </section>
      </section>
    </main>

    <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold text-success">¡Incidencia Aceptada!</h5>
          </div>
          <div class="modal-body">
            <p class="mb-0">La incidencia se ha asignado correctamente. ¿Qué deseas hacer a continuación?</p>
          </div>
          <div class="modal-footer border-0 d-flex justify-content-between pt-3">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="btnContinuar">Seguir viendo</button>
            <button type="button" class="btn btn-primary" id="btnIrAsignadas">Ver mis asignadas</button>
          </div>
        </div>
      </div>
    </div>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="detalle_script.js"></script>
  </body>
</html>
