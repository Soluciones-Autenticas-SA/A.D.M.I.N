// Espera a que el DOM esté completamente cargado
document.addEventListener("DOMContentLoaded", () => {
  function fechaHoy() {
    const hoy = new Date();
    const dia = String(hoy.getDate()).padStart(2, "0");
    const mes = String(hoy.getMonth() + 1).padStart(2, "0");
    const anio = hoy.getFullYear();
    return `${dia}/${mes}/${anio}`;
  }

  function convertirFormatoFecha(fechaString) {
    const [dia, mes, anio] = fechaString.split("/");
    return `${anio}-${mes}-${dia}`;
  }

  const inputFecha = document.getElementById("fecha");
  if (inputFecha) {
    const miFechaLimite = fechaHoy();
    const fechaLimHTML = convertirFormatoFecha(miFechaLimite);
    inputFecha.min = fechaLimHTML; // Bloquea días pasados
  }
});
