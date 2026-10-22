<?php
require_once __DIR__ . '/../../../business/Api/api.php';
requireRole(['docente']);
require_once __DIR__ . '/../../../data/database.php';

$enviado = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $aula = trim($_POST['servicio'] ?? '');
  $descripcion = trim($_POST['descripcion'] ?? '');
  $fecha = str_replace('/', '-', trim($_POST['fecha'] ?? ''));

  if ($aula === '' || $descripcion === '' || $fecha === '') {
    $error = __t('complete_all_request');
  } else {
    try {
      $database = new DatabaseConnection();
      $statement = $database->connection->prepare(
        'INSERT INTO CONFIGURACION (aula, descripcion, fecha_pedido, cedula) VALUES (?, ?, ?, ?)'
      );
      $cedula = $_SESSION['cedula'];
      $statement->bind_param('ssss', $aula, $descripcion, $fecha, $cedula);
      $statement->execute();
      $statement->close();
      $enviado = true;
    } catch (mysqli_sql_exception $exception) {
      error_log($exception->getMessage());
      $error = __t('request_save_error');
    }
  }
}
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars(__t('request_service'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=7">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex justify-content-center align-items-start min-vh-100 bg-light py-4">
    <?php require __DIR__ . '/../shared_header.php'; ?>
    <div class="card w-100 p-3" style="max-width: 750px">
      <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mb-4">
        <div>
          <h1 class="h2 mb-1"><?= htmlspecialchars(__t('service_request_form'), ENT_QUOTES, 'UTF-8') ?></h1>
          <p class="text-muted mb-0"><?= htmlspecialchars(__t('request_service_description'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div>
          <a href="../index.php" class="btn btn-outline-secondary text-nowrap"><?= htmlspecialchars(__t('back_to_menu'), ENT_QUOTES, 'UTF-8') ?></a>
        </div>
      </div>

      <section class="card p-4 shadow-sm">
        <?php if ($enviado): ?><div class="alert alert-success"><?= htmlspecialchars(__t('service_request_success'), ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" title="<?= htmlspecialchars(__t('service'), ENT_QUOTES, 'UTF-8') ?>">
          <div class="mb-3">
            <label for="servicio" class="form-label"><?= htmlspecialchars(__t('room'), ENT_QUOTES, 'UTF-8') ?></label>
            <select id="servicio" name="servicio" class="form-select" required>
              <option value=""><?= htmlspecialchars(__t('select_room'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="TR1"><?= htmlspecialchars(__t('workshop'), ENT_QUOTES, 'UTF-8') ?> 1</option>
              <option value="TR2"><?= htmlspecialchars(__t('workshop'), ENT_QUOTES, 'UTF-8') ?> 2</option>
              <option value="TR3"><?= htmlspecialchars(__t('workshop'), ENT_QUOTES, 'UTF-8') ?> 3</option>
              <option value="LAB1"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?> 1</option>
              <option value="LAB2"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?> 2</option>
              <option value="LAB3"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?> 3</option>
              <option value="LAB4"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?> 4</option>
              <option value="LAB5"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?> 5</option>
              <option value="LAB6"><?= htmlspecialchars(__t('laboratory'), ENT_QUOTES, 'UTF-8') ?> 6</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="fecha" class="form-label"><?= htmlspecialchars(__t('date'), ENT_QUOTES, 'UTF-8') ?></label>
            <input type="date" id="fecha" name="fecha" class="form-control" min="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" data-invalid-date-message="<?= htmlspecialchars(__t('invalid_usage_date'), ENT_QUOTES, 'UTF-8') ?>" required />
          </div>

          <div class="mb-4">
            <label for="descripcion" class="form-label"><?= htmlspecialchars(__t('description'), ENT_QUOTES, 'UTF-8') ?></label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="5" required></textarea>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" onclick="window.location.href = '../index.php'" style="margin-right: 10px;"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
            <button type="submit" class="btn btn-primary"><?= htmlspecialchars(__t('send_request'), ENT_QUOTES, 'UTF-8') ?></button>
          </div>

        <!-- Modal de confirmación -->

        </form>
      </section>
    </div>
    <script src="script.js"></script>
  </body>
</html>
