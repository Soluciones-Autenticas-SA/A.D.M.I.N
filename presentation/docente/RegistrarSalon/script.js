document.addEventListener("DOMContentLoaded", () => {
  const selectTipoSalon = document.getElementById("Salon");
  const subSalonSelectDiv = document.getElementById("subSalonSelect");

  const opcionesSalones = {
    TR: [
      "Taller A (Mecánica)",
      "Taller B (Carpintería)",
      "Taller C (Electricidad)",
    ],
    Lab: [
      "Laboratorio 1 (Química)",
      "Laboratorio 2 (Física)",
      "Laboratorio 3 (Informática)",
      "Laboratorio 4 (Biología)",
    ],
  };

  selectTipoSalon.addEventListener("change", (e) => {
    const tipoSeleccionado = e.target.value;

    if (!tipoSeleccionado) {
      subSalonSelectDiv.innerHTML = `<select class="form-select" disabled><option>Seleccione tipo primero...</option></select>`;
      return;
    }

    let htmlNuevoSelect = `<select name="SalonEspecifico" id="SalonEspecifico" class="form-select" required>`;
    htmlNuevoSelect += `<option value="">Seleccione el número/letra...</option>`;

    opcionesSalones[tipoSeleccionado].forEach((salon) => {
      htmlNuevoSelect += `<option value="${salon}">${salon}</option>`;
    });
    htmlNuevoSelect += `</select>`;

    subSalonSelectDiv.innerHTML = htmlNuevoSelect;
  });

  const selectAnio = document.getElementById("selectAnio");
  const subGrupoSelectDiv = document.getElementById("subGrupoSelect");

  const opcionesGrupos = {
    primero: ["1° A", "1° B", "1° C"],
    segundo: ["2° A", "2° B"],
    tercero: ["3° A", "3° B", "3° C", "3° D"],
  };

  selectAnio.addEventListener("change", (e) => {
    const anioSeleccionado = e.target.value;

    if (!anioSeleccionado) {
      subGrupoSelectDiv.innerHTML = `<select class="form-select" disabled><option>Grupo...</option></select>`;
      return;
    }

    let htmlNuevoSelect = `<select name="GrupoEspecifico" id="GrupoEspecifico" class="form-select" required>`;
    htmlNuevoSelect += `<option value="">Grupo...</option>`;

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
        "Ingresa una fecha válida de hoy o posterior en formato dd/mm/yyyy.",
      );
      inputFecha.reportValidity();
      event.preventDefault();
      return;
    }

    inputFechaDB.value = fechaDB;
    document.getElementById("Registrar").disabled = true;
  });
});
