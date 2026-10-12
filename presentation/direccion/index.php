<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['dire']);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__t('welcome_direction'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <?php require __DIR__ . '/../selector_idioma.php'; ?>
    <div class="w-100 position-relative" style="max-width: 600px; padding: 15px;">

        <header class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <h1 class="m-0 flex-grow-1"><?= htmlspecialchars(__t('welcome_user'), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars((string) ($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>
            <a class="btn btn-outline-danger flex-shrink-0" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>"><?= htmlspecialchars(__t('logout'), ENT_QUOTES, 'UTF-8') ?></a>
        </header>

        <section class="card p-4 shadow-sm">
            <h2><?= htmlspecialchars(__t('selection_panel'), ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="d-flex flex-column gap-3">
                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('view_reports'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="VerInformes" onclick="window.location.href='../Informes/index.php'"><?= htmlspecialchars(__t('view'), ENT_QUOTES, 'UTF-8') ?></button>
                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('view_ticket_history'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="VerHistorial" onclick="window.location.href='../soporte/InfoIncidencias/index.php'"><?= htmlspecialchars(__t('view'), ENT_QUOTES, 'UTF-8') ?></button>
                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('room_information'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="VerSalones" onclick="window.location.href='InfoSalones/index.php'"><?= htmlspecialchars(__t('view'), ENT_QUOTES, 'UTF-8') ?></button>
            </div>
        </section>
    </div>
</body>
</html>
