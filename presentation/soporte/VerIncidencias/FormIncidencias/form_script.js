document.addEventListener("DOMContentLoaded", () => {
  function fechaHoyISO() {
    const hoy = new Date();
    const anio = hoy.getFullYear();
    const mes = String(hoy.getMonth() + 1).padStart(2, "0");
    const dia = String(hoy.getDate()).padStart(2, "0");
    return `${anio}-${mes}-${dia}`;
  }

  const inputFecha = document.getElementById("fecha");
  if (inputFecha) {
    inputFecha.addEventListener("input", () =>
      inputFecha.setCustomValidity(""),
    );
    document
      .getElementById("formulario-incidencia")
      .addEventListener("submit", (event) => {
        if (!inputFecha.value || inputFecha.value < fechaHoyISO()) {
          inputFecha.setCustomValidity(
            "Ingresa una fecha válida de hoy o posterior.",
          );
          inputFecha.reportValidity();
          event.preventDefault();
        }
      });
  }
});
