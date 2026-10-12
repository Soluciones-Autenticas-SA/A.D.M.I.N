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
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('room_info_title'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>
    <section class="position-absolute top-0 end-0 mt-2 me-4">
      <a class="btn btn-outline-secondary mb-3" id="volver-menu"><?= htmlspecialchars(__t('back_to_menu'), ENT_QUOTES, 'UTF-8') ?></a>
    </section>
    <main class="container py-5">
      <section id="salones-info" class="card shadow-sm border-0 rounded-3 p-4 bg-light border border-secondary mx-auto">
        <h1 class="h2 mb-1"><?= htmlspecialchars(__t('room_info_title'), ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="text-muted mb-4"><?= htmlspecialchars(__t('room_info_help'), ENT_QUOTES, 'UTF-8') ?></p>

        <form id="filtros-salones" class="row g-3 mb-4" novalidate>
          <div class="col-12 col-lg-4">
            <label for="buscador" class="form-label"><?= htmlspecialchars(__t('filter_search'), ENT_QUOTES, 'UTF-8') ?></label>
            <input type="search" class="form-control" id="buscador" placeholder="<?= htmlspecialchars(__t('room_or_subject_teacher'), ENT_QUOTES, 'UTF-8') ?>" />
          </div>
          <div class="col-6 col-lg-2">
            <label for="filtro-dia" class="form-label"><?= htmlspecialchars(__t('day'), ENT_QUOTES, 'UTF-8') ?></label>
            <select class="form-select" id="filtro-dia"><option value=""><?= htmlspecialchars(__t('all'), ENT_QUOTES, 'UTF-8') ?></option></select>
          </div>
          <div class="col-6 col-lg-2">
            <label for="filtro-docente" class="form-label"><?= htmlspecialchars(__t('teacher'), ENT_QUOTES, 'UTF-8') ?></label>
            <select class="form-select" id="filtro-docente"><option value=""><?= htmlspecialchars(__t('all'), ENT_QUOTES, 'UTF-8') ?></option></select>
          </div>
          <div class="col-6 col-lg-2">
            <label for="filtro-mes" class="form-label"><?= htmlspecialchars(__t('month'), ENT_QUOTES, 'UTF-8') ?></label>
            <select class="form-select" id="filtro-mes"><option value=""><?= htmlspecialchars(__t('all'), ENT_QUOTES, 'UTF-8') ?></option></select>
          </div>
          <div class="col-6 col-lg-2 d-flex align-items-end">
            <button type="reset" class="btn btn-outline-secondary w-100 text-nowrap" id="limpiar-filtros" title="<?= htmlspecialchars(__t('clear'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(__t('clear'), ENT_QUOTES, 'UTF-8') ?></button>
          </div>
        </form>

        <p id="resultado-filtros" class="small text-muted mb-2" aria-live="polite"></p>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead><tr><th scope="col"><?= htmlspecialchars(__t('date'), ENT_QUOTES, 'UTF-8') ?></th><th scope="col"><?= htmlspecialchars(__t('teacher'), ENT_QUOTES, 'UTF-8') ?></th><th scope="col"><?= htmlspecialchars(__t('room'), ENT_QUOTES, 'UTF-8') ?></th><th scope="col"><?= htmlspecialchars(__t('subject'), ENT_QUOTES, 'UTF-8') ?></th><th scope="col"><?= htmlspecialchars(__t('schedule'), ENT_QUOTES, 'UTF-8') ?></th></tr></thead>
            <tbody id="tabla-salones"></tbody>
          </table>
        </div>
        <p id="sin-resultados" class="text-center text-muted my-4 d-none"><?= htmlspecialchars(__t('no_room_records'), ENT_QUOTES, 'UTF-8') ?></p>
      </section>
    </main>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <!-- user_id embebido para que el JS pueda redirigir al menú correcto -->
    <script>
      const USER_ID = <?= json_encode($_SESSION['user_id'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const REGISTROS_SALONES = <?= json_encode($registrosSalones, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      const TRADUCCIONES_SALONES = <?= json_encode([
          'registroEncontrado' => __t('room_record_found'),
          'registrosEncontrados' => __t('room_records_found'),
      ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="script.js"></script>
  </body>
</html>
