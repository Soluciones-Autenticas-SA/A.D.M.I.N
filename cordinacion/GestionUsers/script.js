const modalPopupAgrUsr = new bootstrap.Modal(document.getElementById('modalAgregandoUsuario'));
const btnConfirmar = document.getElementById('btnConfirmar');
const btnCancelar = document.getElementById('btnCancelar');
const BtnaddUser = document.getElementById('addUserButton');
const modalPopUpConfirmacionUsuario = new bootstrap.Modal(document.getElementById('modalConfirmacionUsuario'));
const BtnAddOtro = document.getElementById("BtnAgregarOtro");
const BtnSalir = document.getElementById("BtnSalir");

 // Aca es para llamar al popup cuando queres agregar un usuario nuevo, el boton esta en el index.html
BtnaddUser.addEventListener('click', function () {
    modalPopupAgrUsr.show();
});

btnConfirmar.addEventListener('click', function () {
    //Aca vean para que el formulario no se envie sin datos, ya que los requerid en html no se transmiten al js
    modalPopupAgrUsr.hide();
    modalPopUpConfirmacionUsuario.show();
    // Aquí pueden agregar la lógica para confirmar la acción, como enviar el formulario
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
