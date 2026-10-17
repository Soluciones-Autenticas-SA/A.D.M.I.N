<?php
require_once __DIR__ . '/../../../business/Api/api.php';
require_once __DIR__ . '/../../../data/users.php';
requireRole(['coordinacion']);

$userList = $userService->all();

$message = match ($_GET['success'] ?? '') {
  'created' => __t('user_created'),
  'deleted' => __t('user_deleted'),
  'updated' => __t('user_updated'),
  default => '',
};
$error = match ($_GET['error'] ?? '') {
  'empty' => __t('required_user_fields'),
  'invalid_cedula' => __t('numeric_identity_card'),
  'duplicate' => __t('duplicate_user'),
  'database' => __t('save_user_error'),
  'coordinacion_exists' => __t('single_coordinator'),
  'protected' => __t('protected_coordinator'),
  'related' => __t('user_has_related_records'),
  default => '',
};
?>
<!doctype html>
<html lang="<?= htmlspecialchars($idiomaActual, ENT_QUOTES, 'UTF-8') ?>">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars(__t('user_management_title'), ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="../../assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../../assets/custom-fonts.css?v=2">
  <link rel="icon" href="../../assets/favicon_ADMIN/favicon.ico" type="image/ico" />
</head>

<body>
  <?php require __DIR__ . '/../../selector_idioma.php'; ?>
  <div class="container">
    <h1 class="text-center h1 mt-4 mt-md-2"><?= htmlspecialchars(__t('user_management_title'), ENT_QUOTES, 'UTF-8') ?></h1>

    <section class="position-md-absolute top-0 end-0 mt-3 me-3 text-center w-100 w-md-auto">
      <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3"><?= htmlspecialchars(__t('back_to_panel'), ENT_QUOTES, 'UTF-8') ?></a>
    </section>

    <section class="card p-2 shadow-sm">
      <h2><?= htmlspecialchars(__t('user_list'), ENT_QUOTES, 'UTF-8') ?></h2>
      <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <table class="table table-striped">
        <thead>
          <tr>
            <th><?= htmlspecialchars(__t('identity_card'), ENT_QUOTES, 'UTF-8') ?></th>
            <th><?= htmlspecialchars(__t('name'), ENT_QUOTES, 'UTF-8') ?></th>
            <th><?= htmlspecialchars(__t('role'), ENT_QUOTES, 'UTF-8') ?></th>
            <th class="text-end"><?= htmlspecialchars(__t('actions'), ENT_QUOTES, 'UTF-8') ?></th>
          </tr>
        </thead>
        <tbody id="userTableBody">
          <?php foreach ($userList as $user): ?>
          <tr>
            <td><?= htmlspecialchars($user['cedula']) ?></td>
            <td><?= htmlspecialchars($user['nombre']) ?></td>
            <td><?= htmlspecialchars(__t(match ($user['rol']) {
              'dire' => 'direction',
              'coordinacion' => 'coordinator',
              'soporte' => 'support',
              default => 'teacher_role',
            }), ENT_QUOTES, 'UTF-8') ?></td>
            <td class="text-end">
              <div class="d-flex flex-column d-md-inline-flex flex-md-row gap-2 justify-content-md-end">
                <button class="btn btn-outline-primary btn-sm w-100 w-md-auto btn-editar-usuario"
                  data-nombre="<?= htmlspecialchars($user['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                  data-cedula="<?= htmlspecialchars($user['cedula'], ENT_QUOTES, 'UTF-8') ?>"
                  data-rol="<?= htmlspecialchars(strtolower($user['rol']), ENT_QUOTES, 'UTF-8') ?>"
                  data-bs-toggle="modal" data-bs-target="#modalEditandoUsuario"
                  data-nombre-original="<?= htmlspecialchars($user['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                  type="button"
                  onclick="document.getElementById('cedulaEdit').value = this.dataset.cedula; document.getElementById('nombreEdit').value = this.dataset.nombre; document.getElementById('rolEditar').value = this.dataset.rol; document.getElementById('rolEditar').disabled = ['coordinacion'].includes(this.dataset.rol); document.getElementById('contraEdit').value = '';"
                  style="margin-right: 10px;"><?= htmlspecialchars(__t('edit'), ENT_QUOTES, 'UTF-8') ?></button>
                <?php if (!in_array(strtolower($user['rol']), ['coordinacion'], true)): ?>
                  <button class="btn btn-outline-danger btn-sm w-100 w-md-auto btn-borrar-usuario"
                    data-cedula="<?= htmlspecialchars($user['cedula'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(__t('delete'), ENT_QUOTES, 'UTF-8') ?></button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <button class="btn btn-primary" id="addUserButton"><?= htmlspecialchars(__t('add_user'), ENT_QUOTES, 'UTF-8') ?></button>
    </section>
  </div>

  <!-- Modal agregar usuario -->
  <div class="modal fade" id="modalAgregandoUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-success"><?= htmlspecialchars(__t('add_user'), ENT_QUOTES, 'UTF-8') ?></h5>
        </div>
        <div class="modal-body">
          <form id="formAgregarUsuario" action="../../../business/crear_usuario.php" method="post">
            <div class="mb-3">
              <label for="cedula" class="form-label"><?= htmlspecialchars(__t('identity_card'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="text" class="form-control" id="cedula" name="cedula" inputmode="numeric" pattern="[0-9]+" maxlength="20" data-numeric-only required />
            </div>
            <div class="mb-3">
              <label for="nombre" class="form-label"><?= htmlspecialchars(__t('name'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="text" class="form-control" id="nombre" name="nombre" required />
            </div>
            <div class="mb-3">
              <label for="contrasena" class="form-label"><?= htmlspecialchars(__t('password'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="password" class="form-control" id="contrasena" name="contrasena" required />
            </div>
            <div class="mb-3">
              <label for="rol" class="form-label"><?= htmlspecialchars(__t('role'), ENT_QUOTES, 'UTF-8') ?></label>
              <select class="form-control" id="rol" name="rol" required>
                <option value=""><?= htmlspecialchars(__t('select_role'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="docente"><?= htmlspecialchars(__t('teacher_role'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="soporte"><?= htmlspecialchars(__t('support'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="coordinacion"><?= htmlspecialchars(__t('coordinator'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="dire"><?= htmlspecialchars(__t('direction'), ENT_QUOTES, 'UTF-8') ?></option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer border-3 d-flex justify-content-between pt-3">
          <button type="submit" form="formAgregarUsuario" class="btn btn-primary" id="btnConfirmar"><?= htmlspecialchars(__t('confirm'), ENT_QUOTES, 'UTF-8') ?></button>
          <button type="button" class="btn btn-secondary" id="btnCancelar"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal confirmación usuario agregado -->
  <div class="modal fade" id="modalConfirmacionUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-success"><?= htmlspecialchars(__t('adding_user'), ENT_QUOTES, 'UTF-8') ?></h5>
        </div>
        <div class="modal-body">
          <p class="mb-0"><?= htmlspecialchars(__t('user_added_success'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="BtnAgregarOtro"><?= htmlspecialchars(__t('add_another'), ENT_QUOTES, 'UTF-8') ?></button>
          <button type="button" class="btn btn-primary" id="BtnSalir"><?= htmlspecialchars(__t('exit'), ENT_QUOTES, 'UTF-8') ?></button>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal editar usuario -->
  <div class="modal fade" id="modalEditandoUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-primary"><?= htmlspecialchars(__t('edit_user'), ENT_QUOTES, 'UTF-8') ?></h5>
        </div>
        <div class="modal-body">
          <form id="formEditarUsuario" action="../../../business/editar_usuario.php" method="post">
            <div class="mb-3">
              <label for="cedulaEdit" class="form-label"><?= htmlspecialchars(__t('identity_card'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="text" class="form-control" id="cedulaEdit" name="cedula" readonly required />
            </div>
            <div class="mb-3">
              <label for="nombreEdit" class="form-label"><?= htmlspecialchars(__t('username'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="text" class="form-control" id="nombreEdit" name="nombre" required />
            </div>
            <div class="mb-3">
              <label for="nombreEditar" class="form-label"><?= htmlspecialchars(__t('password'), ENT_QUOTES, 'UTF-8') ?></label>
              <input type="password" class="form-control" id="contraEdit" name="contrasena" placeholder="<?= htmlspecialchars(__t('new_password'), ENT_QUOTES, 'UTF-8') ?>" />
            </div>
            <div class="mb-3">
              <label for="rolEditar" class="form-label"><?= htmlspecialchars(__t('role'), ENT_QUOTES, 'UTF-8') ?></label>
              <select class="form-control" id="rolEditar" name="rol" required>
                <option value=""><?= htmlspecialchars(__t('select_role'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="docente"><?= htmlspecialchars(__t('teacher_role'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="soporte"><?= htmlspecialchars(__t('support'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="coordinacion"><?= htmlspecialchars(__t('coordinator'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="dire"><?= htmlspecialchars(__t('direction'), ENT_QUOTES, 'UTF-8') ?></option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
            id="btnCancelarEditar"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
          <button type="submit" form="formEditarUsuario" class="btn btn-primary" id="btnGuardarCambios"><?= htmlspecialchars(__t('save_changes'), ENT_QUOTES, 'UTF-8') ?></button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalBorrandoUsuario" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold text-danger"><?= htmlspecialchars(__t('delete_user'), ENT_QUOTES, 'UTF-8') ?></h5>
        </div>
        <div class="modal-body">
          <p class="mb-0"><?= htmlspecialchars(__t('confirm_delete_user'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
            id="btnCancelarBorrar"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
          <form action="../../../business/eliminar_usuario.php" method="post">
            <input type="hidden" name="cedula" id="cedulaUsuarioBorrar">
            <button type="submit" class="btn btn-danger" id="btnConfirmarBorrar"><?= htmlspecialchars(__t('delete'), ENT_QUOTES, 'UTF-8') ?></button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalConfirmarCambios" tabindex="-1" aria-hidden="true" aria-labelledby="tituloConfirmarCambios">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content pixel-modal p-2">
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold" id="tituloConfirmarCambios"><?= htmlspecialchars(__t('confirm'), ENT_QUOTES, 'UTF-8') ?></h5>
        </div>
        <div class="modal-body">
          <p class="mb-0"><?= htmlspecialchars(__t('confirm_user_changes'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between pt-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><?= htmlspecialchars(__t('cancel'), ENT_QUOTES, 'UTF-8') ?></button>
          <button type="button" class="btn btn-primary" id="btnConfirmarCambios"><?= htmlspecialchars(__t('confirm'), ENT_QUOTES, 'UTF-8') ?></button>
        </div>
      </div>
    </div>
  </div>

  <script src="../../assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/numeric-input.js"></script>
  <script src="script.js?v=4"></script>


</body>

</html>