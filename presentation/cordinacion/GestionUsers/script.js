const modalPopupAgrUsr = new bootstrap.Modal(
  document.getElementById("modalAgregandoUsuario"),
);
const btnConfirmar = document.getElementById("btnConfirmar");
const btnCancelar = document.getElementById("btnCancelar");
const BtnaddUser = document.getElementById("addUserButton");

const modalPopUpConfirmacionUsuario = new bootstrap.Modal(
  document.getElementById("modalConfirmacionUsuario"),
);
const BtnAddOtro = document.getElementById("BtnAgregarOtro");
const BtnSalir = document.getElementById("BtnSalir");

const modalPopupEditarUsr = new bootstrap.Modal(
  document.getElementById("modalEditandoUsuario"),
);
const botonesEditarUsr = document.querySelectorAll(".btn-editar-usuario");
const botonesBorrarUsr = document.querySelectorAll(".btn-borrar-usuario");
const modalPopupBorrarUsr = new bootstrap.Modal(
  document.getElementById("modalBorrandoUsuario"),
);
const btnCancelarBorrar = document.getElementById("btnCancelarBorrar");
const btnGuardarCambios = document.getElementById("btnGuardarCambios");
const formEditarUsuario = document.getElementById("formEditarUsuario");

// Aca es para llamar al popup cuando queres agregar un usuario nuevo, el boton esta en el index.php
BtnaddUser.addEventListener("click", function () {
  modalPopupAgrUsr.show();
});

btnCancelar.addEventListener("click", function () {
  modalPopupAgrUsr.hide();
});

//Aqui es para cuando confirmas que queres agregar el usuario
BtnAddOtro.addEventListener("click", function () {
  modalPopUpConfirmacionUsuario.hide();
  modalPopupAgrUsr.show();
});

BtnSalir.addEventListener("click", function () {
  modalPopUpConfirmacionUsuario.hide();
});

botonesEditarUsr.forEach((boton) =>
  boton.addEventListener("click", function () {
    document.getElementById("nombreEdit").value = boton.dataset.nombre;
    document.getElementById("nombreActualEdit").value =
      boton.dataset.nombreOriginal;
    document.getElementById("rolEditar").value = boton.dataset.rol;
    document.getElementById("rolEditar").disabled = [
      "admin",
      "coordinacion",
    ].includes(boton.dataset.rol);
    document.getElementById("rolAdminEdit").value = boton.dataset.rol;
    document.getElementById("contraEdit").value = "";
    modalPopupEditarUsr.show();
  }),
);

botonesBorrarUsr.forEach((boton) =>
  boton.addEventListener("click", function () {
    document.getElementById("nombreUsuarioBorrar").value = boton.dataset.nombre;
    modalPopupBorrarUsr.show();
  }),
);

formEditarUsuario.addEventListener("submit", function (event) {
  if (!window.confirm("¿Estás seguro de guardar estos cambios?")) {
    event.preventDefault();
  }
});
