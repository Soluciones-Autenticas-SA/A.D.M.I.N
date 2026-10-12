function inicializarFormularioRegistro() {
  const selectTipoSalon = document.getElementById("Salon");
  const subSalonSelectDiv = document.getElementById("subSalonSelect");

  const opcionesSalones = {
    TR: [
      ["Taller 1", "Taller 1"],
      ["Taller 2", "Taller 2"],
      ["Taller 3", "Taller 3"],
    ],
    Lab: [
      ["Laboratorio 1", "Laboratorio 1"],
      ["Laboratorio 2", "Laboratorio 2"],
      ["Laboratorio 3", "Laboratorio 3"],
      ["Laboratorio 4", "Laboratorio 4"],
    ],
  };

  selectTipoSalon.addEventListener("change", (e) => {
    const tipoSeleccionado = e.target.value;

    if (!tipoSeleccionado) {
      subSalonSelectDiv.innerHTML = `<select class="form-select" disabled><option>${TRADUCCIONES_REGISTRO.seleccioneTipo}</option></select>`;
      return;
    }

    let htmlNuevoSelect = `<select name="SalonEspecifico" id="SalonEspecifico" class="form-select" required>`;
    htmlNuevoSelect += `<option value="">${TRADUCCIONES_REGISTRO.seleccioneNumero}</option>`;

    opcionesSalones[tipoSeleccionado].forEach(([value, label]) => {
      htmlNuevoSelect += `<option value="${value}">${label}</option>`;
    });
    htmlNuevoSelect += `</select>`;

    subSalonSelectDiv.innerHTML = htmlNuevoSelect;
  });

  const selectAnio = document.getElementById("selectAnio");
  const subGrupoSelectDiv = document.getElementById("subGrupoSelect");

  const gruposM = Array.from(
    { length: 26 },
    (_, index) => `M${String.fromCharCode(65 + index)}`,
  );
  const opcionesGrupos = {
    primero: gruposM,
    segundo: gruposM,
    tercero: gruposM,
    tecnicatura: ["BT"],
  };

  selectAnio.addEventListener("change", (e) => {
    const anioSeleccionado = e.target.value;

    if (!anioSeleccionado) {
      subGrupoSelectDiv.innerHTML = `<select class="form-select" disabled><option>${TRADUCCIONES_REGISTRO.seleccioneGrupo}</option></select>`;
      return;
    }

    let htmlNuevoSelect = `<select name="GrupoEspecifico" id="GrupoEspecifico" class="form-select" required>`;
    htmlNuevoSelect += `<option value="">${TRADUCCIONES_REGISTRO.seleccioneGrupo}</option>`;

    opcionesGrupos[anioSeleccionado].forEach((grupo) => {
      htmlNuevoSelect += `<option value="${grupo}">${grupo}</option>`;
    });
    htmlNuevoSelect += `</select>`;

    subGrupoSelectDiv.innerHTML = htmlNuevoSelect;
  });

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
    const [anio, mes, dia] = fechaHoyISO().split("-");
    inputFecha.value = `${dia}/${mes}/${anio}`;
    inputFecha.addEventListener("input", () =>
      inputFecha.setCustomValidity(""),
    );
  }
  if (inputFechaDB) {
    inputFechaDB.value = fechaHoyISO().replace(/-/g, "/");
  }

  const formRegistro = document.getElementById("formRegistro");

  formRegistro.addEventListener("submit", (event) => {
    const fechaDB = convertirFormatoFecha(inputFecha.value);
    const fechaComparacion = fechaDB?.replace(/\//g, "-");
    if (!fechaDB || fechaComparacion < fechaHoyISO()) {
      inputFecha.setCustomValidity(
        TRADUCCIONES_REGISTRO.fechaInvalida,
      );
      inputFecha.reportValidity();
      event.preventDefault();
      return;
    }

    inputFechaDB.value = fechaDB;
    document.getElementById("Registrar").disabled = true;
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", inicializarFormularioRegistro, {
    once: true,
  });
} else {
  inicializarFormularioRegistro();
}
