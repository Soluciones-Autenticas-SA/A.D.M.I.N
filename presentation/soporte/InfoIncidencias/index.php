<?php require_once __DIR__ . '/../../../business/guard.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Informacion sobre Incidencias</title>
    <link rel="stylesheet" href="../../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../../assets/custom-fonts.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="../../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body>
    <section class="position-absolute top-0 end-0 mt-2 me-4">
      <a class="btn btn-outline-secondary mb-3" id="volver-menu">Volver al Menu</a>
    </section>
    <section
      id="incidencias-info"
      class="card w-75 mt-5 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-4 bg-light border border-secondary mx-auto"
    >
      <h1>Informacion sobre Incidencias Resueltas</h1>
      <p>Aqui se mostrara informacion detallada sobre las incidencias resueltas.</p>

      <a href="detalle_index.php?id=12345" class="card tarjeta-incidencia w-100 mt-4 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-3 bg-light border border-secondary text-decoration-none text-dark" id="incidencia-12345">
        <div class="card-body d-flex flex-column align-items-start p-3">
          <h5 class="card-title">Incidencia #12345</h5>
          <p class="card-text">Descripcion: El sistema se reinicia inesperadamente.</p>
        </div>
      </a>

      <a href="detalle_index.php?id=13123" class="card tarjeta-incidencia w-100 mt-4 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-3 bg-light border border-secondary text-decoration-none text-dark" id="incidencia-13123">
        <div class="card-body d-flex flex-column align-items-start p-3">
          <h5 class="card-title">Incidencia #13123</h5>
          <p class="card-text">Descripcion: Falta teclado.</p>
        </div>
      </a>

      <a href="detalle_index.php?id=14567" class="card tarjeta-incidencia w-100 mt-4 shadow-sm border-0 rounded-3 d-flex flex-column align-items-start p-3 bg-light border border-secondary text-decoration-none text-dark" id="incidencia-14567">
        <div class="card-body d-flex flex-column align-items-start p-3">
          <h5 class="card-title">Incidencia #14567</h5>
          <p class="card-text">Descripcion: Sin mouse.</p>
        </div>
      </a>
    </section>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <!-- user_id embebido para que el JS pueda redirigir al menú correcto -->
    <script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>
    <script src="script.js"></script>
  </body>
</html>
