<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/incidencias.php';
requireRole(['soporte', 'dire', 'coordinacion']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$incidencia = $id ? $incidenciaService->find($id) : null;
if (!$incidencia || $incidencia['estado'] !== 'resuelta') {
    http_response_code(404);
    exit('Incidencia no encontrada.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de la Incidencia</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light text-dark">

    <div class="position-absolute top-0 end-0 mt-3 me-3">
        <a href="index.php" class="btn btn-outline-secondary">Volver al Menu</a>
    </div>

    <div class="w-100 p-3" style="max-width: 850px;">
        <section class="card p-4 shadow-sm border border-secondary rounded-3 bg-white">
            <h1 class="h2 mb-4">Detalle de la Incidencia #<?= (int) $incidencia['ID_INCIDENCIA'] ?></h1>
            <div class="mb-3">
                <p class="mb-2"><strong>Descripción:</strong> <?= htmlspecialchars($incidencia['descripcion']) ?></p>
                <p class="mb-2"><strong>Lugar:</strong> <?= htmlspecialchars($incidencia['aula'] ?? 'No asociado a un salón') ?></p>
                <p class="mb-2"><strong>Fecha de Resolución:</strong> <?= htmlspecialchars($incidencia['fecha_solucion'] ? date('d/m/Y', strtotime($incidencia['fecha_solucion'])) : '') ?></p>
                <p class="mb-2"><strong>Horario de resolución:</strong> <?= htmlspecialchars($incidencia['hora_solucion']) ?></p>
                <p class="mb-3">
                    <strong>Estado:</strong>
                    <span class="badge bg-success px-2.5 py-1.5 fs-6 align-middle">Resuelta</span>
                </p>
                <p><strong class="mb-2">Técnico:</strong> <?= htmlspecialchars($incidencia['soporte_nombre'] ?? 'Sin asignar') ?></p>
                <hr class="text-secondary my-3">
                <p class="mb-0"><strong>Solución Implementada:</strong> <?= htmlspecialchars($incidencia['descripcion_solucion']) ?></p>
            </div>
        </section>
    </div>

<script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
<!-- USER_ID embebido para script.js -->
<script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>
<script src="script.js"></script>
</body>
</html>
