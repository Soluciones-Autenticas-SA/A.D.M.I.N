<?php
require_once __DIR__ . '/../../../../business/Api/api.php';
require_once __DIR__ . '/../../../../data/incidencias.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (!$incidencia || $incidencia['soporte_cedula'] !== $_SESSION['cedula']) {
    http_response_code(404);
    exit('Incidencia no encontrada.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $incidenciaService->resolve($id, trim($_POST['descripcion'] ?? ''), $_POST['fecha'] ?? '', $_POST['hora'] ?? '', $_SESSION['cedula']);
    header('Location: ../detalle_index.php?id=' . $id);
    exit;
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
            <div class="mb-4 border-bottom pb-3">
                <h2 class="h5">Incidencia #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h2>
                <p class="mb-2"><strong>Descripción:</strong> <?= htmlspecialchars($incidencia['descripcion']) ?></p>
                <p class="mb-0"><strong>Lugar:</strong> <?= htmlspecialchars($incidencia['aula'] ?? 'No asociado a un salón') ?></p>
            </div>
            <form id="formulario-incidencia" method="post">
                <section class="mb-3">
                    <h5 class="card-title">Horario y Fecha de resolución</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label">Fecha de resolución</label>
                            <div class="date-picker-control" data-date-picker="fechaDB">
                                <input type="text" class="form-control date-picker-input" id="fecha" data-date-input name="fecha_visible" inputmode="numeric" placeholder="dd/mm/yyyy" pattern="[0-9]{2}/[0-9]{2}/[0-9]{4}" maxlength="10" required>
                                <button type="button" class="date-picker-toggle" data-date-picker-toggle aria-label="Seleccionar fecha" aria-haspopup="dialog" aria-expanded="false" title="Seleccionar fecha">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
                                </button>
                                <div class="date-picker-popover" data-date-picker-popover role="dialog" aria-label="Seleccionar fecha" hidden></div>
                            </div>
                            <input type="hidden" id="fechaDB" name="fecha">
                        </div>
                        <div class="col-md-6">
                            <label for="hora" class="form-label">Hora de resolución</label>
                            <input type="time" class="form-control" id="hora" name="hora" required>
                        </div>
                    </div>
                </section>
                <div class="mb-3">
                    <h5 class="card-title">Descripción de la resolución de la incidencia</h5>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Describa la resolución de la incidencia..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Guardar resolución</button>
            </form>
        </section>
    </section>

    <!-- Modal de confirmación -->

    <script src="../../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../../assets/date-picker.js"></script>
    <script src="form_script.js"></script>
</body>
</html>
