<?php
require_once __DIR__ . '/../../../business/guard.php';
requireRole(['docente']);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Solicitar Servicio</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card w-100 p-3" style="max-width: 750px">
      <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-3 mb-4">
        <div>
          <h1 class="h2 mb-1">Formulario de Solicitud de Servicio</h1>
          <p class="text-muted mb-0">Complete el formulario para solicitar un servicio en un salón específico.</p>
        </div>
        <div>
          <a href="../index.php" class="btn btn-outline-secondary text-nowrap">Volver al Menú</a>
        </div>
      </div>

      <section class="card p-4 shadow-sm">
        <form method="post" title="Servicio">
          <div class="mb-3">
            <label for="servicio" class="form-label">Salón</label>
            <select id="servicio" name="servicio" class="form-select" required>
              <option value="">Seleccione un salón</option>
              <option value="TR1">Taller 1</option>
              <option value="TR2">Taller 2</option>
              <option value="TR3">Taller 3</option>
              <option value="LAB1">Laboratorio 1</option>
              <option value="LAB2">Laboratorio 2</option>
              <option value="LAB3">Laboratorio 3</option>
              <option value="LAB4">Laboratorio 4</option>
              <option value="LAB5">Laboratorio 5</option>
              <option value="LAB6">Laboratorio 6</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" id="fecha" name="fecha" class="form-control" required />
          </div>

          <div class="mb-4">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="5" required></textarea>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" onclick="window.location.href = '../index.php'">Cancelar</button>
            <button type="submit" class="btn btn-primary">Enviar Solicitud</button>
          </div>

        <!-- Modal de confirmación -->

        </form>
      </section>
    </div>
    <script src="script.js"></script>
  </body>
</html>
