<?php
require_once __DIR__ . '/../../../../business/Api/api.php';
require_once __DIR__ . '/../../../../data/incidencias.php';
requireRole(['soporte']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (
    !$incidencia
    || $incidencia['soporte_cedula'] !== $_SESSION['cedula']
    || $incidencia['estado'] !== 'asignada'
) {
    http_response_code(404);
    exit('Incidencia no encontrada.');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha = trim($_POST['fecha'] ?? '');
    $hora = trim($_POST['hora'] ?? '');
    $fechaValidada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    $fechaValida = $fechaValidada !== false
        && $fechaValidada->format('Y-m-d') === $fecha
        && $fecha >= date('Y-m-d');
    $horaValida = preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $hora) === 1;

    if ($descripcion === '' || !$fechaValida || !$horaValida) {
        $error = __t('invalid_resolution_form');
    } else {
        $incidenciaService->resolve($id, $descripcion, $fecha, $hora, $_SESSION['cedula']);
        header('Location: ../detalle_index.php?id=' . $id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__t('resolution_form'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/custom-fonts.css?v=7">
    <link rel="icon" href="../../../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body>
    <?php require __DIR__ . '/../../../selector_idioma.php'; ?>
    <section class="container p-4 d-flex flex-column align-items-center">
        <h1 class="text-center h2 mt-5 mt-md-2 mb-2"><?= htmlspecialchars(__t('resolution_form'), ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars(__t('resolution_instructions'), ENT_QUOTES, 'UTF-8') ?></p>

        <section class="position-absolute top-0 end-0 mt-3 me-3">
            <a href="../index.php" class="btn btn-outline-secondary mb-3"><?= htmlspecialchars(__t('back_to_queue'), ENT_QUOTES, 'UTF-8') ?></a>
        </section>
    </section>
    <section class="container" style="max-width: 900px;">
        <section class="card p-3 shadow-sm">
            <form id="formulario-incidencia" method="post">
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <section class="mb-3">
                    <h5 class="card-title"><?= htmlspecialchars(__t('resolution_datetime'), ENT_QUOTES, 'UTF-8') ?></h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label"><?= htmlspecialchars(__t('resolution_date'), ENT_QUOTES, 'UTF-8') ?></label>
                            <input type="date" class="form-control" id="fecha" name="fecha" min="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($_POST['fecha'] ?? '', ENT_QUOTES, 'UTF-8') ?>" data-invalid-date-message="<?= htmlspecialchars(__t('invalid_usage_date'), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="hora" class="form-label"><?= htmlspecialchars(__t('resolution_time'), ENT_QUOTES, 'UTF-8') ?></label>
                            <input type="time" class="form-control" id="hora" name="hora" value="<?= htmlspecialchars($_POST['hora'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                    </div>
                </section>
                <div class="mb-3">
                    <h5 class="card-title"><?= htmlspecialchars(__t('resolution_description'), ENT_QUOTES, 'UTF-8') ?></h5>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="<?= htmlspecialchars(__t('resolution_placeholder'), ENT_QUOTES, 'UTF-8') ?>" required><?= htmlspecialchars($_POST['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><?= htmlspecialchars(__t('save_resolution'), ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </section>
    </section>

    <script src="../../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="form_script.js"></script>
</body>
</html>
