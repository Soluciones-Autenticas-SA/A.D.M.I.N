<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['coordinacion']);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__t('welcome_coordinator'), ENT_QUOTES, 'UTF-8') ?></title>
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
                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('manage_users'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="BtnGestionar"><?= htmlspecialchars(__t('btn_manage'), ENT_QUOTES, 'UTF-8') ?></button>

                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('reports'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="BtnInformes"><?= htmlspecialchars(__t('btn_view_reports'), ENT_QUOTES, 'UTF-8') ?></button>

                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('incident_management'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="BtnGestionarIncidencias"><?= htmlspecialchars(__t('btn_manage_incidents'), ENT_QUOTES, 'UTF-8') ?></button>
            </div>
        </section>
    </div>
    <script src="script.js"></script>
</body>
</html>
