<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte', 'dire', 'coordinacion']);
$incidencias = $incidenciaService->resolved();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Informacion sobre Incidencias</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <section class="position-absolute top-0 end-0 mt-2 me-4">
      <a class="btn btn-outline-secondary btn-sm mb-3" id="volver-menu">Volver</a>
    </section>
    <section
      id="incidencias-info"
      class="card w-75 mt-5 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-4 bg-light border border-secondary mx-auto"
    >
      <h1>Informacion sobre Incidencias Resueltas</h1>
      <p>Aqui se mostrara informacion detallada sobre las incidencias resueltas.</p>

      <?php foreach ($incidencias as $incidencia): ?>
      <a href="detalle_index.php?id=<?= (int) $incidencia['ID_INCIDENCIA'] ?>" class="card tarjeta-incidencia w-100 mt-4 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-3 bg-light border border-secondary text-decoration-none text-dark" style="margin-left: 1px; margin-right: 10px">
        <div class="card-body d-flex flex-column align-items-start p-3">
          <h5 class="card-title">Incidencia #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h5>
          <p class="card-text">Descripción: <?= htmlspecialchars($incidencia['descripcion']) ?></p>
          <p class="card-text">Lugar: <?= htmlspecialchars($incidencia['aula'] ?? 'No asociado a un salón') ?></p>
          <p class="card-text mb-0">Solución: <?= htmlspecialchars($incidencia['descripcion_solucion']) ?></p>
        </div>
      </a>
      <?php endforeach; ?>
      <?php if (!$incidencias): ?><p class="text-muted mt-3">No hay incidencias resueltas.</p><?php endif; ?>
    </section>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <!-- user_id embebido para que el JS pueda redirigir al menú correcto -->
    <script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>
    <script src="script.js"></script>
  </body>
</html>
