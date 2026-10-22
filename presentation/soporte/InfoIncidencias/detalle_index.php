<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte', 'dire', 'coordinacion']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (!$incidencia || $incidencia['estado'] !== 'resuelta') {
    http_response_code(404);
    exit(__t('incident_not_found'));
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__t('incident_details'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=6">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico">
    <style>
        .technician-label {
            font-family: Arial, sans-serif !important;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light text-dark">
    <?php require __DIR__ . '/../../selector_idioma.php'; ?>

    <div class="position-absolute top-0 end-0 mt-3 me-3">
        <a href="index.php" class="btn btn-outline-secondary"><?= htmlspecialchars(__t('back_to_menu'), ENT_QUOTES, 'UTF-8') ?></a>
    </div>

    <div class="w-100 p-3" style="max-width: 850px;">
        <section class="card p-4 shadow-sm border border-secondary rounded-3 bg-white">
            <h1 class="h2 mb-4"><?= htmlspecialchars(__t('incident_details'), ENT_QUOTES, 'UTF-8') ?> #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h1>
            <div class="mb-3">
                <p class="mb-2"><strong><?= htmlspecialchars(__t('incident_description'), ENT_QUOTES, 'UTF-8') ?></strong> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion']) ?></span></p>
                <p class="mb-2"><strong><?= htmlspecialchars(__t('incident_location'), ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($incidencia['aula'] ?? __t('no_room_associated'), ENT_QUOTES, 'UTF-8') ?></p>
                <p class="mb-2"><strong><?= htmlspecialchars(__t('resolution_date'), ENT_QUOTES, 'UTF-8') ?>:</strong> <?= htmlspecialchars($incidencia['fecha_solucion'] ? date('d/m/Y', strtotime($incidencia['fecha_solucion'])) : '') ?></p>
                <p class="mb-2"><strong><?= htmlspecialchars(__t('resolution_time'), ENT_QUOTES, 'UTF-8') ?>:</strong> <?= htmlspecialchars($incidencia['hora_solucion']) ?></p>
                <p class="mb-3">
                    <strong><?= htmlspecialchars(__t('incident_status'), ENT_QUOTES, 'UTF-8') ?></strong>
                    <span class="badge bg-success px-2.5 py-1.5 fs-6 align-middle"><?= htmlspecialchars(__t('resolved'), ENT_QUOTES, 'UTF-8') ?></span>
                </p>
                <p><strong class="technician-label mb-2"><?= htmlspecialchars(__t('technician'), ENT_QUOTES, 'UTF-8') ?>:</strong> <?= htmlspecialchars($incidencia['soporte_nombre'] ?? __t('unassigned'), ENT_QUOTES, 'UTF-8') ?></p>
                <hr class="text-secondary my-3">
                <p class="mb-0"><strong><?= htmlspecialchars(__t('implemented_solution'), ENT_QUOTES, 'UTF-8') ?>:</strong> <span class="descripcion-incidencia"><?= htmlspecialchars($incidencia['descripcion_solucion']) ?></span></p>
            </div>
        </section>
    </div>

<script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
<!-- USER_ID embebido para script.js -->
<script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>
<script src="script.js"></script>
</body>
</html>
