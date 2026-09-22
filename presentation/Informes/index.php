    <?php
    require_once __DIR__ . '/../../business/guard.php';
    requireRole(['coordinacion', 'dire']);
    ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Informes - A.D.M.I.N</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="bg-light py-4">
    <div class="container" style="max-width: 1000px">
      <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
          <h1 class="display-6 fw-bold md-5">Análisis</h1>
        </div>
        <div class="d-flex flex-column align-items-end">
          <a class="btn btn-outline-danger btn-sm px-3" id="user_info">Cerrar</a>
        </div>
      </div>

      <div class="row g-4">
        <!-- Grafico de Linea -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2">Tiempos de Reparación de incidencias</h5>
            <div class="card-body position-relative" style="min-height: 250px">
              <canvas id="chartTiempos"></canvas>
            </div>
          </div>
        </div>

        <!-- Grafico de Torta -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2">Distribución de Errores en Laboratorios y Talleres</h5>
            <div class="card-body position-relative d-flex justify-content-center" style="min-height: 250px">
              <canvas id="chartDistribucion"></canvas>
            </div>
          </div>
        </div>


        <!-- Grafico de Barras -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2">Comparativa de errores comunes</h5>
            <div class="card-body position-relative" style="min-height: 250px">
              <canvas id="chartErrores"></canvas>
            </div>
          </div>
        </div>

        <!-- Turnos -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2">Turno con más incidencias</h5>
            <div class="card-body mt-4">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Mañana <span class="badge bg-danger rounded-pill">45</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Tarde <span class="badge bg-warning rounded-pill">30</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Noche <span class="badge bg-info rounded-pill">20</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- user_id embebido para que el JS sepa a qué menú volver -->
    <script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
