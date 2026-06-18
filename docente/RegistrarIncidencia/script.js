const selectIncidencia = document.getElementById("Incidencia");
const contenedorDescripcion = document.getElementById("Descripcion");
const formIncidencia = document.getElementById("incidenciaForm");
const modalExito = new bootstrap.Modal(document.getElementById("modalExito"));

// 1. Detectar si eligen "Otro" para crear los elementos de forma nativa
selectIncidencia.addEventListener("change", () => {
  // .replaceChildren() vacía el contenedor de forma segura y eficiente
  contenedorDescripcion.replaceChildren();

  if (selectIncidencia.value === "Otro") {
    // Crear la etiqueta <label>
    const label = document.createElement("label");
    label.htmlFor = "otraDescripcion"; // En JS se usa 'htmlFor' en lugar del atributo 'for'
    label.className = "form-label";
    label.textContent = "Especifique la incidencia";

    // Crear el <textarea>
    const textarea = document.createElement("textarea");
    textarea.id = "otraDescripcion";
    textarea.name = "otraDescripcion";
    textarea.className = "form-control";
    textarea.rows = 1;
    textarea.placeholder = "Detalle el problema aquí...";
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

// 2. Controlar el envío del Formulario
formIncidencia.addEventListener("submit", (e) => {
  e.preventDefault();
  modalExito.show();
});

// 3. Botón "Volver al Menú" dentro del modal
document.getElementById("closePopup").addEventListener("click", () => {
  window.location.href = "../index.html";
});

// 4. Botón "Registrar Otra" dentro del modal
document.getElementById("registrarOtra").addEventListener("click", () => {
  formIncidencia.reset();
  contenedorDescripcion.replaceChildren(); // Limpieza segura de los elementos hijos
  modalExito.hide();
});
