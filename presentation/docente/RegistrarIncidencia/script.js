const selectIncidencia = document.getElementById("Incidencia");
const contenedorDescripcion = document.getElementById("Descripcion");
const formIncidencia = document.getElementById("incidenciaForm");
const modalExito = new bootstrap.Modal(document.getElementById("modalExito"));

selectIncidencia.addEventListener("change", () => {
  contenedorDescripcion.replaceChildren();

  if (selectIncidencia.value === "Otro") {
    const label = document.createElement("label");
    label.htmlFor = "otraDescripcion";
    label.className = "form-label";
    label.textContent = TRADUCCIONES_INCIDENCIA.especifiqueIncidencia;

    const textarea = document.createElement("textarea");
    textarea.id = "otraDescripcion";
    textarea.name = "otraDescripcion";
    textarea.className = "form-control";
    textarea.rows = 1;
    textarea.placeholder = TRADUCCIONES_INCIDENCIA.detallePlaceholder;
    textarea.required = true;

    // Aplicamos los estilos para controlar el comportamiento visual
    textarea.style.resize = "none";
    textarea.style.overflowY = "hidden";

    // Escuchamos el evento de escritura directamente en este textarea
    textarea.addEventListener("input", () => {
      textarea.style.height = "auto";
      textarea.style.height = textarea.scrollHeight + "px";
    });

    // Inyectamos los nodos recién creados al contenedor
    contenedorDescripcion.appendChild(label);
    contenedorDescripcion.appendChild(textarea);
  }
});

formIncidencia.addEventListener("submit", (e) => {
  const boton = document.getElementById("Registrar");
  boton.disabled = true;
  boton.textContent = TRADUCCIONES_INCIDENCIA.guardando;
});

document.getElementById("closePopup").addEventListener("click", () => {
  window.location.href = "../index.php";
});

document.getElementById("registrarOtra").addEventListener("click", () => {
  formIncidencia.reset();
  contenedorDescripcion.replaceChildren(); // Limpieza segura de los elementos hijos
  modalExito.hide();
});
