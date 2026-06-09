const selectIncidencia = document.getElementById("Incidencia");
const contenedorDescripcion = document.getElementById("Descripcion");
const formIncidencia = document.getElementById("incidenciaForm");
const modalExito = new bootstrap.Modal(document.getElementById("modalExito"));

formIncidencia.addEventListener("submit", (e) => {
  e.preventDefault();

  // Aquí envian datos reales
  modalExito.show();
});

document.getElementById("closePopup").addEventListener("click", () => {
  window.location.href = "../index.html";
});

document.getElementById("registrarOtra").addEventListener("click", () => {
  formIncidencia.reset();
  contenedorDescripcion.innerHTML = "";
  modalExito.hide();
});
