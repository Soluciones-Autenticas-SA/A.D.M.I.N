const modalPopupAgrUsr = new bootstrap.Modal(document.getElementById('modalAgregandoUsuario'));
const btnConfirmar = document.getElementById('btnConfirmar');
const btnCancelar = document.getElementById('btnCancelar');
const BtnaddUser = document.getElementById('addUserButton');

const modalPopUpConfirmacionUsuario = new bootstrap.Modal(document.getElementById('modalConfirmacionUsuario'));
const BtnAddOtro = document.getElementById("BtnAgregarOtro");
const BtnSalir = document.getElementById("BtnSalir");

const modalPopupEditarUsr = new bootstrap.Modal(document.getElementById('modalEditandoUsuario'));
const BtnEditUsr = document.getElementById("BtnEditarUsuario");
const BtnBorrarUsr = document.getElementById("BtnBorrarUsuario");
const modalPopupBorrarUsr = new bootstrap.Modal(document.getElementById('modalBorrandoUsuario'));
const btnConfirmarBorrar = document.getElementById("btnConfirmarBorrar");
const btnCancelarBorrar = document.getElementById("btnCancelarBorrar");
const btnGuardarCambios = document.getElementById("btnGuardarCambios");

// Aca es para llamar al popup cuando queres agregar un usuario nuevo, el boton esta en el index.php
BtnaddUser.addEventListener('click', function () {
    modalPopupAgrUsr.show();
    
});

btnConfirmar.addEventListener('click', function () {
    //Aca vean para que el formulario no se envie sin datos, ya que los requerid en html no se transmiten al js
    modalPopupAgrUsr.hide();
    modalPopUpConfirmacionUsuario.show();
});

btnCancelar.addEventListener('click', function () {
    modalPopupAgrUsr.hide();
});


//Aqui es para cuando confirmas que queres agregar el usuario
BtnAddOtro.addEventListener('click', function () {
    modalPopUpConfirmacionUsuario.hide();
    modalPopupAgrUsr.show();
    
});

BtnSalir.addEventListener('click', function () {
    modalPopUpConfirmacionUsuario.hide();
});

BtnEditUsr.addEventListener('click', function () {
    modalPopupEditarUsr.show();
});

BtnBorrarUsr.addEventListener('click', function () {
    modalPopupBorrarUsr.show();
});

btnConfirmarBorrar.addEventListener('click', function () {
    modalPopupBorrarUsr.hide();
});

btnCancelarBorrar.addEventListener('click', function () {
    modalPopupBorrarUsr.hide();
});

btnGuardarCambios.addEventListener('click', function () {
    modalPopupEditarUsr.hide();
});