const modalPopup = new bootstrap.Modal(
  document.getElementById("modalConfirmacion"),
);
const btnAceptar = document.getElementById("btnAceptar");
const btnIrAsignadas = document.getElementById("btnIrAsignadas");

btnAceptar.addEventListener("click", function () {
  modalPopup.show();
});

btnIrAsignadas.addEventListener("click", function () {
  modalPopup.hide();
  window.location.href = "../VerIncidencias/index.html";
});

const btnRechazar = document.getElementById("btnRechazar");
btnRechazar.addEventListener("click", function (e) {
  e.preventDefault();
  window.location.href = "../BandejaDeInci/index.html";
});

const btnContinuar = document.getElementById("btnContinuar");
btnContinuar.addEventListener("click", function (e) {
  e.preventDefault();
  window.location.href = "../BandejaDeInci/index.html";
});
