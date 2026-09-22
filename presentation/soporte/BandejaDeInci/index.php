<?php
require_once __DIR__ . '/../../../business/guard.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte']);
$incidencias = $incidenciaService->pending();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bandeja de Incidencias</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <div class="container p-4 d-flex flex-column align-items-center">
      <h2 class="mt-4 md:mt-2">Bandeja de Incidencias</h2>
      <p>Lista de incidencias pendientes.</p>
    </div>
    <section class="position-absolute top-0 end-0 mt-3 me-3">
      <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3">Volver al Menu</a>
    </section>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
        <table class="table table-striped table-hover mb-0" id="tabla-incidencias">
          <thead>
            <tr>
              <th>ID</th>
              <th>Descripción</th>
              <th>Estado</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody id="cuerpo-tabla">
            <?php foreach ($incidencias as $incidencia): ?>
            <tr class="fila-clickable" data-id="<?= (int) $incidencia['ID_INCIDENCIA'] ?>" style="cursor: pointer">
              <td><?= (int) $incidencia['ID_INCIDENCIA'] ?></td>
              <td><?= htmlspecialchars($incidencia['descripcion']) ?></td>
              <td><span class="badge bg-warning text-dark">Pendiente</span></td>
              <td class="text-end">
                <button class="btn btn-outline-info btn-sm">Ver detalles</button>
              </td>
              

            </tr>
            <?php endforeach; ?>
            <?php if (!$incidencias): ?><tr><td colspan="4" class="text-center text-muted">No hay incidencias pendientes.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </section>
    </section>

    <nav aria-label="Paginación de resultados">
      <ul id="pagination-container" class="pagination pagination-sm justify-content-center px-2 px-md-0 mt-3"></ul>
    </nav>
    <script src="script.js"></script>
  </body>
</html>
