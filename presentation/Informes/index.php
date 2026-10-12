    <?php
    require_once __DIR__ . '/../../business/Api/api.php';
    requireRole(['coordinacion', 'dire']);
    ?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('analysis'), ENT_QUOTES, 'UTF-8') ?> - A.D.M.I.N</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="bg-light py-4">
    <?php require __DIR__ . '/../selector_idioma.php'; ?>
    <div class="container" style="max-width: 1000px">
      <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
          <h1 class="display-6 fw-bold md-5"><?= htmlspecialchars(__t('analysis'), ENT_QUOTES, 'UTF-8') ?></h1>
        </div>
        <div class="d-flex flex-column align-items-end">
          <a class="btn btn-outline-danger btn-sm px-3" id="user_info"><?= htmlspecialchars(__t('close'), ENT_QUOTES, 'UTF-8') ?></a>
        </div>
      </div>

      <div class="row g-4">
        <!-- Grafico de Linea -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2"><?= htmlspecialchars(__t('repair_times'), ENT_QUOTES, 'UTF-8') ?></h5>
            <div class="card-body position-relative" style="height: 300px; width: 100%;">
              <canvas id="chartTiempos"></canvas>
            </div>
          </div>
        </div>

        <!-- Grafico de Torta -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2"><?= htmlspecialchars(__t('error_distribution'), ENT_QUOTES, 'UTF-8') ?></h5>
            <div class="card-body position-relative d-flex justify-content-center" style="height: 300px; width: 100%">
              <canvas id="chartDistribucion"></canvas>
            </div>
          </div>
        </div>


        <!-- Grafico de Barras -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2"><?= htmlspecialchars(__t('common_errors'), ENT_QUOTES, 'UTF-8') ?></h5>
            <div class="card-body position-relative" style="height: 300px; width: 100%;">
              <canvas id="chartErrores"></canvas>
            </div>
          </div>
        </div>

        <!-- Turnos -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm p-3">
            <h5 class="card-title text-secondary border-bottom pb-2"><?= htmlspecialchars(__t('most_incidents_shift'), ENT_QUOTES, 'UTF-8') ?></h5>
            <div class="card-body mt-4">
              <ul class="list-group">
                <li id="turnosSinDatos" class="list-group-item text-muted"><?= htmlspecialchars(__t('no_shift_data'), ENT_QUOTES, 'UTF-8') ?></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- user_id embebido para que el JS sepa a qué menú volver -->
    <script>
      const USER_ID = <?= json_encode($_SESSION['user_id'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const TRADUCCIONES_INFORMES = <?= json_encode([
          'horasPromedio' => __t('average_hours'),
          'horas' => __t('hours'),
          'cantidadReportes' => __t('report_count'),
          'sinDatosTurnos' => __t('no_shift_data'),
          'sinRegistro' => __t('unregistered_room'),
          'turnos' => [
              'Matutino' => __t('morning'),
              'Vespertino' => __t('afternoon'),
              'Nocturno' => __t('night'),
          ],
          'tiposIncidencia' => [
              'Periferico' => __t('missing_peripheral'),
              'Pantalla' => __t('screen_not_working'),
              'Teclado' => __t('keyboard_not_working'),
              'Computadora' => __t('computer_not_working'),
              'Software' => __t('software_issue'),
              'Otro' => __t('other_specify'),
          ],
      ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
