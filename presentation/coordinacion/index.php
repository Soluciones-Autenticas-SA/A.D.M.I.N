<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['coordinacion']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinación</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <div class="w-100 position-relative" style="max-width: 600px; padding: 15px;">

        <h1 class="h1 mt-3 pe-5" style="padding-right: 120px !important;">Bienvenido Coordinador</h1>

        <section class="position-absolute top-0 end-0 mt-4 me-3">
            <a class="btn btn-outline-danger" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>">Logout</a>
        </section>

        <section class="card p-4 shadow-sm">
            <h2>Panel de Selección:</h2>
            <div class="d-flex flex-column gap-3">
                <h4>Gestion de Usuarios</h4>
                <button class="btn btn-secondary" id="BtnGestionar">Gestionar</button>

                <h4>Informes</h4>
                <button class="btn btn-secondary" id="BtnInformes">Ver Informes</button>

                <h4>Gestionar Incidencias</h4>
                <button class="btn btn-secondary" id="BtnGestionarIncidencias">Gestionar Incidencias</button>
            </div>
        </section>
    </div>
    <script src="script.js"></script>
</body>
</html>
