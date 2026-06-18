const elementosPorPagina = 10;
const paginasPorBloque = 10;

let paginaActual = 1;

const tbodyTabla = document.getElementById("cuerpo-tabla");
const containerPaginacion = document.getElementById("pagination-container");

const filasOmitidas = tbodyTabla ? [...tbodyTabla.querySelectorAll("tr")] : [];
const totalElementos = filasOmitidas.length; // Automáticamente dará 20
const totalPaginas = Math.ceil(totalElementos / elementosPorPagina);

function filtrarTabla() {
  if (filasOmitidas.length === 0) return;

  const indiceInicio = (paginaActual - 1) * elementosPorPagina;
  const indiceFin = indiceInicio + elementosPorPagina;

  filasOmitidas.forEach((fila, index) => {
    if (index >= indiceInicio && index < indiceFin) {
      fila.style.display = ""; // Muestra la fila original
    } else {
      fila.style.display = "none"; // Oculta la fila original
    }
  });
}

function generarPaginacion() {
  if (!containerPaginacion) return;
  containerPaginacion.textContent = "";

  // Botón Anterior
  if (paginaActual > 1) {
    const liAnterior = document.createElement("li");
    liAnterior.className = "page-item";
    const aAnterior = document.createElement("a");
    aAnterior.className = "page-link";
    aAnterior.href = "#";
    aAnterior.innerHTML = "&lsaquo; Anterior";
    aAnterior.addEventListener("click", (e) => {
      e.preventDefault();
      cambiarPagina(paginaActual - 1);
    });
    liAnterior.appendChild(aAnterior);
    containerPaginacion.appendChild(liAnterior);
  }

  const bloqueActual = Math.floor((paginaActual - 1) / paginasPorBloque);
  const paginaInicio = bloqueActual * paginasPorBloque + 1;
  const paginaFin = Math.min(paginaInicio + paginasPorBloque - 1, totalPaginas);

  // Números de Página
  for (let i = paginaInicio; i <= paginaFin; i++) {
    const li = document.createElement("li");

    if (i === paginaActual) {
      li.className = "page-item active";
      li.setAttribute("aria-current", "page");
      const span = document.createElement("span");
      span.className = "page-link";
      span.textContent = i;
      li.appendChild(span);
    } else {
      li.className = "page-item";
      const a = document.createElement("a");
      a.className = "page-link";
      a.href = "#";
      a.textContent = i;
      a.addEventListener("click", (e) => {
        e.preventDefault();
        cambiarPagina(i);
      });
      li.appendChild(a);
    }
    containerPaginacion.appendChild(li);
  }

  // Botón Siguiente
  if (paginaActual < totalPaginas) {
    const liSiguiente = document.createElement("li");
    liSiguiente.className = "page-item";
    const aSiguiente = document.createElement("a");
    aSiguiente.className = "page-link";
    aSiguiente.href = "#";
    aSiguiente.innerHTML = "Siguiente &rsaquo;";
    aSiguiente.addEventListener("click", (e) => {
      e.preventDefault();
      cambiarPagina(paginaActual + 1);
    });
    liSiguiente.appendChild(aSiguiente);
    containerPaginacion.appendChild(liSiguiente);
  }
}

function cambiarPagina(nuevaPagina) {
  paginaActual = nuevaPagina;

  // Actualiza la barra de navegación de forma estética sin recargar
  const nuevaUrl =
    window.location.protocol +
    "//" +
    window.location.host +
    window.location.pathname +
    `?id=${nuevaPagina}`;
  window.history.pushState({ path: nuevaUrl }, "", nuevaUrl);

  filtrarTabla();
  generarPaginacion();
}

document.addEventListener("DOMContentLoaded", () => {
  // Captura el ID inicial si existe en la URL al cargar
  const urlParams = new URLSearchParams(window.location.search);
  paginaActual = parseInt(urlParams.get("id")) || 1;

  filtrarTabla();
  generarPaginacion();
});

const tabla = document.getElementById("tabla-incidencias");

tabla.addEventListener("click", function (event) {
  const fila = event.target.closest(".fila-clickable");
  if (fila) {
    const id = fila.getAttribute("data-id");
    window.location.href = `detalle_index.html?id=${id}`;
  }
});
