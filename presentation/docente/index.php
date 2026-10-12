<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['docente']);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(__t('welcome_teacher'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <?php require __DIR__ . '/shared_header.php'; ?>

    <div class="w-100 position-relative" style="max-width: 600px; padding: 15px;">

        <h1 class="m-0 fs-3"><?= htmlspecialchars(__t('welcome_user'), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars((string) ($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>

        <section class="card p-4 shadow-sm">
            <h2><?= htmlspecialchars(__t('selection_panel'), ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="d-flex flex-column gap-3">
                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('request_service'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="Solicitar"><?= htmlspecialchars(__t('request_service'), ENT_QUOTES, 'UTF-8') ?></button>

                <h4 class="fs-5 text-dark"><?= htmlspecialchars(__t('register_usage'), ENT_QUOTES, 'UTF-8') ?></h4>
                <button class="btn btn-secondary" id="Registrar"><?= htmlspecialchars(__t('register_usage'), ENT_QUOTES, 'UTF-8') ?></button>
            </div>
        </section>

    </div>
    <script src="script.js"></script>
</body>
</html>
