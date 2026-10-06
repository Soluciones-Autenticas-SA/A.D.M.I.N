<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
require_once __DIR__ . '/../../../data/database.php';
requireRole(['soporte']);
$incidencias = $incidenciaService->pending();
$database = new DatabaseConnection();
$configuraciones = $database->connection->query(
  "SELECT ID_Pedido, aula, descripcion, fecha_pedido, estado
   FROM CONFIGURACION
   WHERE estado = 'pendiente'
  ORDER BY fecha_pedido DESC, ID_Pedido DESC"
)->fetch_all(MYSQLI_ASSOC);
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
              <th>Lugar</th>
              <th>Estado</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody id="cuerpo-tabla">
            <?php foreach ($incidencias as $incidencia): ?>
            <tr class="fila-clickable" data-id="<?= (int) $incidencia['ID_INCIDENCIA'] ?>" style="cursor: pointer">
              <td><?= (int) $incidencia['ID_INCIDENCIA'] ?></td>
              <td><?= htmlspecialchars($incidencia['descripcion']) ?></td>
              <td><?= htmlspecialchars($incidencia['aula'] ?? 'No asociado a un salón') ?></td>
              <td><span class="badge bg-warning text-dark">Pendiente</span></td>
              <td class="text-end">
                <button class="btn btn-outline-info btn-sm">Ver detalles</button>
              </td>
              

            </tr>
            <?php endforeach; ?>
            <?php if (!$incidencias): ?><tr><td colspan="5" class="text-center text-muted">No hay incidencias pendientes.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </section>
    </section>

    <nav aria-label="Paginación de resultados">
      <ul id="pagination-container" class="pagination pagination-sm justify-content-center px-2 px-md-0 mt-3"></ul>
    </nav>

    <div class="container p-4 d-flex flex-column align-items-center">
      <h2 class="mt-4">Solicitudes de servicio</h2>
      <p>Lista de solicitudes enviadas desde Servicio.</p>
    </div>
    <section class="container" style="max-width: 900px">
      <section class="card p-3 shadow-sm">
         <?php if (($_GET['success'] ?? '') === 'configuracion_aceptada'): ?><div class="alert alert-success">Solicitud aceptada correctamente.</div><?php endif; ?>
        <table class="table table-striped table-hover mb-0" id="tabla-configuraciones">
          <thead>
            <tr>
              <th>ID</th>
              <th>Salón</th>
              <th>Descripción</th>
              <th>Fecha</th>
              <th class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody id="cuerpo-configuraciones">
            <?php foreach ($configuraciones as $configuracion): ?>
            <tr class="fila-configuracion" data-id="<?= (int) $configuracion['ID_Pedido'] ?>" style="cursor: pointer">
              <td><?= (int) $configuracion['ID_Pedido'] ?></td>
              <td><?= htmlspecialchars($configuracion['aula']) ?></td>
              <td><?= htmlspecialchars($configuracion['descripcion']) ?></td>
              <td><?= htmlspecialchars(date('d/m/Y', strtotime($configuracion['fecha_pedido']))) ?></td>
              <td class="text-end">
                <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                  <button class="btn btn-outline-info btn-sm" type="button">Ver detalles</button>
                  <form action="../../../business/aceptar_configuracion.php" method="post" class="d-inline m-0">
                    <input type="hidden" name="id" value="<?= (int) $configuracion['ID_Pedido'] ?>">
                    <button class="btn btn-success btn-sm" type="submit">Aceptar</button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$configuraciones): ?><tr><td colspan="5" class="text-center text-muted">No hay solicitudes de servicio.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </section>
    </section>
    <nav aria-label="Paginación de solicitudes de servicio">
      <ul id="pagination-configuraciones" class="pagination pagination-sm justify-content-center px-2 px-md-0 mt-3"></ul>
    </nav>
    <script src="script.js"></script>
  </body>
</html>
