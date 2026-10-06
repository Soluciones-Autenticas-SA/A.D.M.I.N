<?php
require_once __DIR__ . '/../../../business/Api/api.php';
requireRole(['dire', 'coordinacion']);
require_once __DIR__ . '/../../../data/database.php';

$database = new DatabaseConnection();
  $result = $database->connection->query(
  'SELECT r.fecha_creacion, r.hora_entrada, r.hora_salida, r.aula, r.asignatura, u.nombre AS docente
   FROM REGISTRO r
   INNER JOIN USUARIO u ON u.cedula = r.cedula
   ORDER BY r.fecha_creacion DESC, r.hora_entrada DESC'
);
$registrosSalones = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Informacion de salones</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <section class="position-absolute top-0 end-0 mt-2 me-4">
      <a class="btn btn-outline-secondary mb-3" id="volver-menu">Volver al Menu</a>
    </section>
    <main class="container py-5">
      <section id="salones-info" class="card shadow-sm border-0 rounded-3 p-4 bg-light border border-secondary mx-auto">
        <h1 class="h2 mb-1">Información sobre salones</h1>
        <p class="text-muted mb-4">Buscá y filtrá los registros de uso por día, docente o mes.</p>

        <form id="filtros-salones" class="row g-3 mb-4" novalidate>
          <div class="col-12 col-lg-4">
            <label for="buscador" class="form-label">Buscar</label>
            <input type="search" class="form-control" id="buscador" placeholder="Salón, materia o docente" />
          </div>
          <div class="col-6 col-lg-2">
            <label for="filtro-dia" class="form-label">Día</label>
            <select class="form-select" id="filtro-dia"><option value="">Todos</option></select>
          </div>
          <div class="col-6 col-lg-3">
            <label for="filtro-docente" class="form-label">Docente</label>
            <select class="form-select" id="filtro-docente"><option value="">Todos</option></select>
          </div>
          <div class="col-6 col-lg-2">
            <label for="filtro-mes" class="form-label">Mes</label>
            <select class="form-select" id="filtro-mes"><option value="">Todos</option></select>
          </div>
          <div class="col-6 col-lg-1 d-flex align-items-end">
            <button type="reset" class="btn btn-outline-secondary w-90 text-nowrap" id="limpiar-filtros" title="Limpiar filtros">Limpiar</button>
          </div>
        </form>

        <p id="resultado-filtros" class="small text-muted mb-2" aria-live="polite"></p>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead><tr><th scope="col">Fecha</th><th scope="col">Docente</th><th scope="col">Salón</th><th scope="col">Materia</th><th scope="col">Horario</th></tr></thead>
            <tbody id="tabla-salones"></tbody>
          </table>
        </div>
        <p id="sin-resultados" class="text-center text-muted my-4 d-none">No se encontraron registros con esos filtros.</p>
      </section>
    </main>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <!-- user_id embebido para que el JS pueda redirigir al menú correcto -->
    <script>
      const USER_ID = <?= json_encode($_SESSION['user_id'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const REGISTROS_SALONES = <?= json_encode($registrosSalones, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="script.js"></script>
  </body>
</html>
