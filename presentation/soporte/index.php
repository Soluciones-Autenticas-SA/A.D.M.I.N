<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['soporte', 'coordinacion']);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Soporte</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="w-100 position-relative" style="max-width: 600px; padding: 15px">
      <section class="position-absolute top-0 end-0 mt-3 me-3 d-flex gap-2">
        <?php if (($_SESSION['user_id'] ?? '') === 'coordinacion'): ?>
          <a class="btn btn-outline-primary btn-sm" href="../coordinacion/index.php">Volver</a>
        <?php endif; ?>
        <a class="btn btn-outline-danger btn-sm" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>">Logout</a>
      </section>

      <h1 class="mb-4">Menu de Soporte</h1>

      <section class="card p-4 shadow-sm">
        <h2 class="mb-4">Panel de Selección:</h2>
        <div class="d-flex flex-column gap-3">
          <div>
            <h4 class="fs-5 text-dark">Ingresar a la bandeja de incidencias</h4>
            <a href="BandejaDeInci/index.php" class="btn btn-secondary w-100 mt-1" id="IngresarBandeja">Ingresar</a>
          </div>
          <div class="mt-2">
            <h4 class="fs-5 text-dark">Ver incidencias asignadas</h4>
            <a href="VerIncidencias/index.php" class="btn btn-secondary w-100 mt-1" id="VerIncidencias">Ver</a>
          </div>
          <div class="mt-2">
            <h4 class="fs-5 text-dark">Informacion de Incidencias</h4>
            <a href="InfoIncidencias/index.php" class="btn btn-secondary w-100 mt-1" id="Ver">Ver</a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
