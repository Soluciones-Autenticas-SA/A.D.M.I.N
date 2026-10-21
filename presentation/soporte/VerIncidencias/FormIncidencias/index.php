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
        $error = 'Completa la descripción e ingresa una fecha válida de hoy o posterior y una hora válida.';
    } else {
        $incidenciaService->resolve($id, $descripcion, $fecha, $hora, $_SESSION['cedula']);
        header('Location: ../detalle_index.php?id=' . $id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario De Incidencias</title>
    <link rel="stylesheet" href="../../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/custom-fonts.css">
    <link rel="icon" href="../../../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body>
    <section class="container p-4 d-flex flex-column align-items-center">
        <h1 class="text-center h2 mt-5 mt-md-2 mb-2">Formulario de Incidencias</h1>
        <p>Indica cómo resolviste la incidencia.</p>

        <section class="position-absolute top-0 end-0 mt-3 me-3">
            <a href="../index.php" class="btn btn-outline-secondary mb-3">Volver a la Bandeja</a>
        </section>
    </section>
    <section class="container" style="max-width: 900px;">
        <section class="card p-3 shadow-sm">
            <form id="formulario-incidencia" method="post">
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <section class="mb-3">
                    <h5 class="card-title">Horario y Fecha de resolución</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label">Fecha de resolución</label>
                            <input type="date" class="form-control" id="fecha" name="fecha" min="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($_POST['fecha'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="hora" class="form-label">Hora de resolución</label>
                            <input type="time" class="form-control" id="hora" name="hora" value="<?= htmlspecialchars($_POST['hora'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                    </div>
                </section>
                <div class="mb-3">
                    <h5 class="card-title">Descripción de la resolución de la incidencia</h5>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Describa la resolución de la incidencia..." required><?= htmlspecialchars($_POST['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Guardar resolución</button>
            </form>
        </section>
    </section>

    <!-- Modal de confirmación -->

    <script src="../../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="form_script.js"></script>
</body>
</html>
