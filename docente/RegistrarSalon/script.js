document.addEventListener("DOMContentLoaded", () => {
  // ==========================================
  // 1. CONTROL DINÁMICO DE SALONES
  // ==========================================
  const selectTipoSalon = document.getElementById("Salon");
  const subSalonSelectDiv = document.getElementById("subSalonSelect");

  // Corregido "Talleres" por "TR" para emparejar con el value del HTML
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

  // ==========================================
  // 2. CONTROL DINÁMICO DE AÑOS Y GRUPOS
  // ==========================================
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

  // ==========================================
  // 3. RESTRICCIÓN DE FECHA (Mínimo Hoy)
  // ==========================================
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

  // ==========================================
  // 4. ENVÍO Y VALIDACIÓN DEL FORMULARIO
  // ==========================================
  const formRegistro = document.getElementById("formRegistro");

  formRegistro.addEventListener("submit", (e) => {
    e.preventDefault(); // Evita que la página recargue bruscamente

    const formData = new FormData(formRegistro);
    const datosRegistro = Object.fromEntries(formData.entries());

    // Mapeo manual del Switch de Incidencias
    datosRegistro.Incidencia = document.getElementById("Incidencia").checked
      ? "Sí"
      : "No";

    console.log("Datos listos para enviar:", datosRegistro);

    alert(
      `¡Registro completado con éxito para la asignatura de ${datosRegistro.Asignatura}!`,
    );

    // Inteligencia de redirección: Si hubo incidencia va a reportarla, sino vuelve al menú principal
    if (datosRegistro.Incidencia === "Sí") {
      window.location.href = "../RegistrarIncidencia/index.html";
    } else {
      window.location.href = "../index.html";
    }
  });
});
