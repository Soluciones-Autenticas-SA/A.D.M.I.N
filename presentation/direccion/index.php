<?php
require_once __DIR__ . '/../../business/Api/api.php';
requireRole(['dire']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu direccion</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/custom-fonts.css">
    <link rel="icon" href="../assets/favicon_ADMIN/favicon.ico" type="image/ico">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="w-100 position-relative" style="max-width: 600px; padding: 15px;">

        <h1>Bienvenido Dirección</h1>

        <section class="position-absolute top-0 end-0 mt-3 me-3">
            <a class="btn btn-outline-danger" href="<?= htmlspecialchars($paths->url('/business/logout.php')) ?>">Logout</a>
        </section>

        <section class="card p-4 shadow-sm">
            <h2>Panel de Selección:</h2>
            <div class="d-flex flex-column gap-3">
                <h4>Ver Informes</h4>
                <button class="btn btn-secondary" id="VerInformes" onclick="window.location.href='../Informes/index.php'">Ver</button>
                <h4>Ver Historial de tickets</h4>
                <button class="btn btn-secondary" id="VerHistorial" onclick="window.location.href='../soporte/InfoIncidencias/index.php'">Ver</button>
                <h4>Información de salones</h4>
                <button class="btn btn-secondary" id="VerSalones" onclick="window.location.href='InfoSalones/index.php'">Ver</button>
            </div>
        </section>
    </div>
</body>
</html>
