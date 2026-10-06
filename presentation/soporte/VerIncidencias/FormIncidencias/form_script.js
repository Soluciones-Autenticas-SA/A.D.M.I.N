document.addEventListener("DOMContentLoaded", () => {
  function fechaHoyISO() {
    const hoy = new Date();
    const anio = hoy.getFullYear();
    const mes = String(hoy.getMonth() + 1).padStart(2, "0");
    const dia = String(hoy.getDate()).padStart(2, "0");
    return `${anio}-${mes}-${dia}`;
  }

  function convertirFormatoFecha(fechaString) {
    const partes = /^([0-9]{2})\/([0-9]{2})\/([0-9]{4})$/.exec(fechaString);
    if (!partes) return null;

    const [, dia, mes, anio] = partes;
    const fecha = new Date(Number(anio), Number(mes) - 1, Number(dia));
    if (
      fecha.getFullYear() !== Number(anio) ||
      fecha.getMonth() !== Number(mes) - 1 ||
      fecha.getDate() !== Number(dia)
    ) {
      return null;
    }

    return `${anio}/${mes}/${dia}`;
  }

  const inputFecha = document.getElementById("fecha");
  const inputFechaDB = document.getElementById("fechaDB");
  if (inputFecha) {
    inputFecha.addEventListener("input", () =>
      inputFecha.setCustomValidity(""),
    );
    document
      .getElementById("formulario-incidencia")
      .addEventListener("submit", (event) => {
        const fechaDB = convertirFormatoFecha(inputFecha.value);
        const fechaISO = fechaDB?.replace(/\//g, "-");
        if (!fechaDB || fechaISO < fechaHoyISO()) {
          inputFecha.setCustomValidity(
            "Ingresa una fecha válida de hoy o posterior en formato dd/mm/yyyy.",
          );
          inputFecha.reportValidity();
          event.preventDefault();
          return;
        }

        inputFechaDB.value = fechaDB;
      });
  }
});
