<?php
require_once __DIR__ . '/../../../business/Api/api.php';
requireRole(['docente']);
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('usage_registration'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link class="rounded-circle" rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex flex-column align-items-center py-4 bg-light">
    <?php require __DIR__ . '/../shared_header.php'; ?>
    <script>
      const TRADUCCIONES_REGISTRO = <?= json_encode([
          'seleccioneTipo' => __t('select_type_first'),
          'seleccioneNumero' => __t('select_room_number_letter'),
          'seleccioneGrupo' => __t('select_group'),
          'fechaInvalida' => __t('invalid_usage_date'),
      ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <div class="w-100 p-3" style="max-width: 750px">
      <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-center mb-4 w-100 text-center text-md-start">
        <div class="mb-3 mb-md-0">
          <h1 class="h2 mb-1"><?= htmlspecialchars(__t('usage_registration'), ENT_QUOTES, 'UTF-8') ?></h1>
          <p class="text-muted mb-0"><?= htmlspecialchars(__t('usage_register_description'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div>
          <a href="../index.php" class="btn btn-outline-secondary btn-sm"><?= htmlspecialchars(__t('back_to_menu'), ENT_QUOTES, 'UTF-8') ?></a>
        </div>
      </div>

      <section class="card p-4 shadow-sm">
        <form id="formRegistro" action="../../../business/crear_registro.php" method="post">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label for="fecha" class="form-label"><?= htmlspecialchars(__t('date'), ENT_QUOTES, 'UTF-8') ?></label>
              <div class="date-picker-control" data-date-picker="fechaDB">
                <input type="text" id="fecha" name="fecha_visible" class="form-control date-picker-input" data-date-input value="<?= date('d/m/Y') ?>" inputmode="numeric" placeholder="dd/mm/yyyy" pattern="[0-9]{2}/[0-9]{2}/[0-9]{4}" maxlength="10" readonly required />
                <button type="button" class="date-picker-toggle" data-date-picker-toggle aria-label="<?= htmlspecialchars(__t('select_date'), ENT_QUOTES, 'UTF-8') ?>" aria-haspopup="dialog" aria-expanded="false" title="<?= htmlspecialchars(__t('select_date'), ENT_QUOTES, 'UTF-8') ?>">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
                </button>
                <div class="date-picker-popover" data-date-picker-popover role="dialog" aria-label="<?= htmlspecialchars(__t('select_date'), ENT_QUOTES, 'UTF-8') ?>" hidden></div>
              </div>
              <input type="hidden" id="fechaDB" name="fecha" value="<?= date('Y/m/d') ?>" />
            </div>
            <div class="col-md-4">
              <label for="horaEntrada" class="form-label"><?= htmlspecialchars(__t('start_time'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="time" id="horaEntrada" name="horaEntrada" class="form-control" required />
            </div>
            <div class="col-md-4">
              <label for="horaSalida" class="form-label"><?= htmlspecialchars(__t('end_time'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="time" id="horaSalida" name="horaSalida" class="form-control" required />
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6" id="Salones">
              <label for="Salon" class="form-label"><?= htmlspecialchars(__t('room_type'), ENT_QUOTES, 'UTF-8') ?></label>
              <select name="Salon" id="Salon" class="form-select" required>
                <option value=""><?= htmlspecialchars(__t('select_room_type'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="TR"><?= htmlspecialchars(__t('workshop'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="Lab"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?></option>
              </select>
            </div>
            <div class="col-md-6" id="secSalonContainer">
              <label class="form-label"><?= htmlspecialchars(__t('specific_room'), ENT_QUOTES, 'UTF-8') ?></label>
              <div id="subSalonSelect">
                <select class="form-select" disabled>
                  <option><?= htmlspecialchars(__t('select_type_first'), ENT_QUOTES, 'UTF-8') ?></option>
                </select>
              </div>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label for="selectAnio" class="form-label"><?= htmlspecialchars(__t('year'), ENT_QUOTES, 'UTF-8') ?></label>
              <select id="selectAnio" name="Anio" class="form-select" required>
                <option value=""><?= htmlspecialchars(__t('select_year'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="primero">1° <?= htmlspecialchars(__t('year'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="segundo">2° <?= htmlspecialchars(__t('year'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="tercero">3° <?= htmlspecialchars(__t('year'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="tecnicatura"><?= htmlspecialchars(__t('technical_degree'), ENT_QUOTES, 'UTF-8') ?></option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label"><?= htmlspecialchars(__t('group'), ENT_QUOTES, 'UTF-8') ?></label>
              <div id="subGrupoSelect">
                <select class="form-select" disabled>
                  <option><?= htmlspecialchars(__t('select_group'), ENT_QUOTES, 'UTF-8') ?></option>
                </select>
              </div>
            </div>
            <div class="col-md-6" id="Asignatura">
              <label for="inputAsignatura" class="form-label"><?= htmlspecialchars(__t('subject'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="text" id="inputAsignatura" name="Asignatura" class="form-control" placeholder="<?= htmlspecialchars(__t('subject_example'), ENT_QUOTES, 'UTF-8') ?>" required />
            </div>
          </div>

          <div class="row g-3 align-items-center mb-4">
            <div class="col-md-6">
              <span class="form-label d-block mb-2"><?= htmlspecialchars(__t('shift'), ENT_QUOTES, 'UTF-8') ?></span>
              <div class="d-flex gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" id="manana" name="turno" value="Matutino" checked />
                  <label class="form-check-label" for="manana"><?= htmlspecialchars(__t('morning'), ENT_QUOTES, 'UTF-8') ?></label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" id="tarde" name="turno" value="Vespertino" />
                  <label class="form-check-label" for="tarde"><?= htmlspecialchars(__t('afternoon'), ENT_QUOTES, 'UTF-8') ?></label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" id="noche" name="turno" value="Nocturno" />
                  <label class="form-check-label" for="noche"><?= htmlspecialchars(__t('night'), ENT_QUOTES, 'UTF-8') ?></label>
                </div>
              </div>
            </div>
            <div class="col-md-6 pt-md-4">
              <div class="form-check form-switch bg-light p-3 rounded border">
                <input class="form-check-input ms-0 me-2" type="checkbox" id="Incidencia" name="Incidencia" />
                <label class="form-check-label fw-bold text-secondary" for="Incidencia"><?= htmlspecialchars(__t('incident_occurred'), ENT_QUOTES, 'UTF-8') ?></label>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" onclick="window.location.href = '../index.php'" style="margin-right: 10px;"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
            <button id="Registrar" type="submit" class="btn btn-success px-4"><?= htmlspecialchars(__t('register_usage'), ENT_QUOTES, 'UTF-8') ?></button>
          </div>
        </form>
      </section>
    </div>
    <script src="../../assets/date-picker.js"></script>
    <script src="script.js?v=3"></script>
  </body>
</html>
