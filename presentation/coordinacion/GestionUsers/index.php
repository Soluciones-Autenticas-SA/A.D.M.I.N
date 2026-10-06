<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/users.php';
requireRole(['coordinacion']);

$userList = $userService->all();

$message = match ($_GET['success'] ?? '') {
  'created' => 'Usuario creado correctamente.',
  'deleted' => 'Usuario eliminado correctamente.',
  'updated' => 'Usuario actualizado correctamente.',
  default => '',
};
$error = match ($_GET['error'] ?? '') {
  'empty' => 'Completá todos los campos y elegí un rol válido.',
  'duplicate' => 'Ya existe un usuario con ese nombre.',
  'database' => 'No se pudo guardar el usuario.',
  'coordinacion_exists' => 'Solo puede existir un usuario con rol coordinacion.',
  'protected' => 'El usuario coordinacion no se puede eliminar.',
  'related' => 'No se puede eliminar: el usuario tiene registros relacionados.',
  default => '',
};
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gestionar Usuarios</title>
  <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css">
  <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
</head>

<body>
  <div class="container">
    <h1 class="text-center h1 mt-4 mt-md-2">Gestionar Usuarios</h1>

    <section class="position-md-absolute top-0 end-0 mt-3 me-3 text-center w-100 w-md-auto">
      <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3">Volver al Panel</a>
    </section>

    <section class="card p-2 shadow-sm">
      <h2>Lista de Usuarios</h2>
      <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <table class="table table-striped">
        <thead>
          <tr>
            <th>CI</th>
            <th>Nombre</th>
            <th>Rol</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody id="userTableBody">
          <?php foreach ($userList as $user): ?>
          <tr>
            <td><?= htmlspecialchars($user['cedula']) ?></td>
            <td><?= htmlspecialchars($user['nombre']) ?></td>
            <td><?= htmlspecialchars($user['rol'] === 'dire' ? 'Dirección' : ucfirst($user['rol'])) ?></td>
            <td class="text-end">
              <div class="d-flex flex-column d-md-inline-flex flex-md-row gap-2 justify-content-md-end">
                <button class="btn btn-outline-primary btn-sm w-100 w-md-auto btn-editar-usuario"
                  data-nombre="<?= htmlspecialchars($user['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                  data-cedula="<?= htmlspecialchars($user['cedula'], ENT_QUOTES, 'UTF-8') ?>"
                  data-rol="<?= htmlspecialchars(strtolower($user['rol']), ENT_QUOTES, 'UTF-8') ?>"
                  data-bs-toggle="modal" data-bs-target="#modalEditandoUsuario"
                  data-nombre-original="<?= htmlspecialchars($user['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                  type="button"
                  onclick="document.getElementById('cedulaEdit').value = this.dataset.cedula; document.getElementById('nombreEdit').value = this.dataset.nombre; document.getElementById('rolEditar').value = this.dataset.rol; document.getElementById('rolEditar').disabled = ['coordinacion'].includes(this.dataset.rol); document.getElementById('contraEdit').value = '';" style="margin-right: 10px;">Editar</button>
                <?php if (!in_array(strtolower($user['rol']), ['coordinacion'], true)): ?>
                  <button class="btn btn-outline-danger btn-sm w-100 w-md-auto btn-borrar-usuario"
                    data-cedula="<?= htmlspecialchars($user['cedula'], ENT_QUOTES, 'UTF-8') ?>">Eliminar</button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <button class="btn btn-primary" id="addUserButton">Agregar Usuario</button>
    </section>
  </div>

  <!-- Modal agregar usuario -->
  <div class="modal fade" id="modalAgregandoUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-success">Agregar Usuario</h5>
        </div>
        <div class="modal-body">
          <form id="formAgregarUsuario" action="../../../business/crear_usuario.php" method="post">
            <div class="mb-3">
              <label for="cedula" class="form-label">Cédula</label>
              <input type="text" class="form-control" id="cedula" name="cedula" maxlength="20" required />
            </div>
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="nombre" name="nombre" required />
            </div>
            <div class="mb-3">
              <label for="contrasena" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="contrasena" name="contrasena" required />
            </div>
            <div class="mb-3">
              <label for="rol" class="form-label">Rol</label>
              <select class="form-control" id="rol" name="rol" required>
                <option value="">Seleccionar rol</option>
                <option value="docente">Docente</option>
                <option value="soporte">Soporte</option>
                <option value="coordinacion">Coordinación</option>
                <option value="dire">Dirección</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="submit" form="formAgregarUsuario" class="btn btn-primary" id="btnConfirmar">Confirmar</button>
          <button type="button" class="btn btn-secondary" id="btnCancelar">Cancelar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal confirmación usuario agregado -->
  <div class="modal fade" id="modalConfirmacionUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-success">Agregando Usuario</h5>
        </div>
        <div class="modal-body">
          <p class="mb-0">El usuario se ha agregado correctamente. ¿Qué deseas hacer a continuación?</p>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="BtnAgregarOtro">Agregar
            Otro</button>
          <button type="button" class="btn btn-primary" id="BtnSalir">Salir</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal editar usuario -->
  <div class="modal fade" id="modalEditandoUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-primary">Editar Usuario</h5>
        </div>
        <div class="modal-body">
          <form id="formEditarUsuario" action="../../../business/editar_usuario.php" method="post">
            <div class="mb-3">
              <label for="cedulaEdit" class="form-label">Cédula</label>
              <input type="text" class="form-control" id="cedulaEdit" name="cedula" readonly required />
            </div>
            <div class="mb-3">
              <label for="nombreEdit" class="form-label">Nombre de usuario</label>
              <input type="text" class="form-control" id="nombreEdit" name="nombre" required />
            </div>
            <div class="mb-3">
              <label for="nombreEditar" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="contraEdit" name="contrasena" placeholder="Nueva contraseña" />
            </div>
            <div class="mb-3">
              <label for="rolEditar" class="form-label">Rol</label>
              <select class="form-control" id="rolEditar" name="rol" required>
                <option value="">Seleccionar rol</option>
                <option value="docente">Docente</option>
                <option value="soporte">Soporte</option>
                <option value="coordinacion">Coordinación</option>
                <option value="dire">Dirección</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
            id="btnCancelarEditar">Cancelar</button>
          <button type="submit" form="formEditarUsuario" class="btn btn-primary" id="btnGuardarCambios">Guardar Cambios</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalBorrandoUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-danger">Eliminar Usuario</h5>
        </div>
        <div class="modal-body">
          <p class="mb-0">¿Estás seguro de que deseas eliminar este usuario?</p>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
            id="btnCancelarBorrar">Cancelar</button>
          <form action="../../../business/eliminar_usuario.php" method="post">
            <input type="hidden" name="cedula" id="cedulaUsuarioBorrar">
            <button type="submit" class="btn btn-danger" id="btnConfirmarBorrar">Eliminar</button>
          </form>
        </div>
      </div>
    </div>
  </div>


  <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js?v=3"></script>


</body>

</html>