<?php require_once __DIR__ . '/../../../business/guard.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registrar Incidencia</title>
    <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
    <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
  </head>
  <body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="w-100 p-3" style="max-width: 600px">
      <div class="text-center mb-4">
        <h1 class="h2 mb-1">Registrar Incidencia</h1>
        <p class="text-muted">Reporte los problemas técnicos del aula.</p>
      </div>

      <section class="card p-4 shadow-sm">
        <form method="post" id="incidenciaForm">
          <div class="mb-3">
            <label for="alumno" class="form-label">Alumno / Responsable</label>
            <input type="text" id="alumno" name="alumno" class="form-control" placeholder="Nombre completo" required />
          </div>

          <div id="PcAfectada" class="mb-3">
            <label for="pc" class="form-label">Computadora Afectada</label>
            <select name="pc" id="pc" class="form-select" required>
              <option value="">Seleccione una computadora...</option>
              <option value="PC1">PC 1</option>
              <option value="PC2">PC 2</option>
              <option value="PC3">PC 3</option>
              <option value="PC4">PC 4</option>
              <option value="PC5">PC 5</option>
              <option value="PC6">PC 6</option>
              <option value="PC7">PC 7</option>
              <option value="PC8">PC 8</option>
              <option value="PC9">PC 9</option>
              <option value="PC10">PC 10</option>
              <option value="PC11">PC 11</option>
              <option value="PC12">PC 12</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="Incidencia" class="form-label">Tipo de Incidencia</label>
            <select name="Incidencia" id="Incidencia" class="form-select" required>
              <option value="">Seleccione una opción...</option>
              <option value="Periferico">Falta un periférico</option>
              <option value="Pantalla">Pantalla no prende</option>
              <option value="Teclado">Teclado no funciona</option>
              <option value="Computadora">Computadora no prende</option>
              <option value="Software">Mal funcionamiento del software</option>
              <option value="Otro">Otro (Especificar)</option>
            </select>
          </div>

          <div id="Descripcion" class="mb-4"></div>

          <div class="d-flex justify-content-end">
            <button type="submit" id="Registrar" class="btn btn-primary px-4">Registrar Incidencia</button>
          </div>
        </form>
      </section>
    </div>

    <div class="modal fade" id="modalExito" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold text-success">¡Registro Exitoso!</h5>
          </div>
          <div class="modal-body">
            <p class="mb-1">La incidencia ha sido guardada correctamente.</p>
            <p class="text-muted mb-0">¿Desea registrar otra incidencia?</p>
          </div>
          <div class="modal-footer border-0 d-flex justify-content-end gap-2 pt-3">
            <button type="button" class="btn btn-secondary" id="closePopup">Volver al Menú</button>
            <button type="button" class="btn btn-success" id="registrarOtra">Registrar Otra</button>
          </div>
        </div>
      </div>
    </div>

    <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
  </body>
</html>
