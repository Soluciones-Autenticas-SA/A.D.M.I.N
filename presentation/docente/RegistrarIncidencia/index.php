<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['docente']);

$registroId = filter_input(INPUT_GET, 'registro_id', FILTER_VALIDATE_INT) ?: null;
$registrada = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pc = trim($_POST['pc'] ?? '');
  $tipo = trim($_POST['Incidencia'] ?? '');
  $responsable = trim($_POST['alumno'] ?? '');
  $descripcion = $tipo === 'Otro' ? trim($_POST['otraDescripcion'] ?? '') : $tipo;

  if ($pc === '' || $tipo === '' || $responsable === '' || $descripcion === '' || empty($_SESSION['cedula'])) {
    $error = __t('complete_incident_data');
  } else {
    try {
      $incidenciaService->create($pc, $responsable, $tipo, $descripcion, $_SESSION['cedula'], $registroId);
      $registrada = true;
    } catch (mysqli_sql_exception $exception) {
      error_log($exception->getMessage());
      $error = __t('incident_save_error');
    }
  }
}
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('incident_report_title'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <?php require __DIR__ . '/../shared_header.php'; ?>
    <script>
      const TRADUCCIONES_INCIDENCIA = <?= json_encode([
          'especifiqueIncidencia' => __t('specify_incident'),
          'detallePlaceholder' => __t('incident_details_placeholder'),
          'guardando' => __t('saving'),
      ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <div class="w-100 p-3" style="max-width: 600px">
      <div class="text-center mb-4">
        <h1 class="h2 mb-1"><?= htmlspecialchars(__t('incident_report_title'), ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="text-muted"><?= htmlspecialchars(__t('incident_report_help'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>

      <section class="card p-4 shadow-sm">
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" id="incidenciaForm">
          <?php if ($registroId): ?><input type="hidden" name="registro_id" value="<?= (int) $registroId ?>" /><?php endif; ?>
          <div class="mb-3">
            <label for="alumno" class="form-label"><?= htmlspecialchars(__t('student_or_responsible'), ENT_QUOTES, 'UTF-8') ?></label>
            <input type="text" id="alumno" name="alumno" class="form-control" placeholder="<?= htmlspecialchars(__t('full_name'), ENT_QUOTES, 'UTF-8') ?>" required />
          </div>

          <div id="PcAfectada" class="mb-3">
            <label for="pc" class="form-label"><?= htmlspecialchars(__t('affected_computer'), ENT_QUOTES, 'UTF-8') ?></label>
            <select name="pc" id="pc" class="form-select" required>
              <option value=""><?= htmlspecialchars(__t('choose_computer'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="PC1">PC 1</option>
              <option value="PC2">PC 2</option>
              <option value="PC3">PC 3</option>
              <option value="PC4">PC 4</option>
              <option value="PC5">PC 5</option>
              <option value="PC6">PC 6</option>
              <option value="PC7">PC 7</option>
              <option value="PC8">PC 8</option>
              <option value="PC9">PC 9</option>
              <option value="PC10">PC 10</option>
              <option value="PC11">PC 11</option>
              <option value="PC12">PC 12</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="Incidencia" class="form-label"><?= htmlspecialchars(__t('incident_type'), ENT_QUOTES, 'UTF-8') ?></label>
            <select name="Incidencia" id="Incidencia" class="form-select" required>
              <option value=""><?= htmlspecialchars(__t('choose_option'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Periferico"><?= htmlspecialchars(__t('missing_peripheral'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Pantalla"><?= htmlspecialchars(__t('screen_not_working'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Teclado"><?= htmlspecialchars(__t('keyboard_not_working'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Computadora"><?= htmlspecialchars(__t('computer_not_working'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Software"><?= htmlspecialchars(__t('software_issue'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Otro"><?= htmlspecialchars(__t('other_specify'), ENT_QUOTES, 'UTF-8') ?></option>
            </select>
          </div>

          <div id="Descripcion" class="mb-4"></div>

          <div class="d-flex justify-content-end">
            <button type="submit" id="Registrar" class="btn btn-primary px-4"><?= htmlspecialchars(__t('register_incident'), ENT_QUOTES, 'UTF-8') ?></button>
          </div>
        </form>
      </section>
    </div>

    <div class="modal fade" id="modalExito" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold text-success"><?= htmlspecialchars(__t('registration_success'), ENT_QUOTES, 'UTF-8') ?></h5>
          </div>
          <div class="modal-body">
            <p class="mb-1"><?= htmlspecialchars(__t('incident_saved_success'), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="text-muted mb-0"><?= htmlspecialchars(__t('register_another_prompt'), ENT_QUOTES, 'UTF-8') ?></p>
          </div>
          <div class="modal-footer border-0 d-flex justify-content-end gap-2 pt-3">
            <button type="button" class="btn btn-secondary" id="closePopup"><?= htmlspecialchars(__t('back_to_menu'), ENT_QUOTES, 'UTF-8') ?></button>
            <button type="button" class="btn btn-success" id="registrarOtra"><?= htmlspecialchars(__t('register_another'), ENT_QUOTES, 'UTF-8') ?></button>
          </div>
        </div>
      </div>
    </div>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <?php if ($registrada): ?><script>new bootstrap.Modal(document.getElementById('modalExito')).show();</script><?php endif; ?>
  </body>
</html>
