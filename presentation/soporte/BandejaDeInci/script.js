const elementosPorPagina = 10;
const paginasPorBloque = 10;

let paginaActual = 1;
let filasOmitidas = [];
let totalPaginas = 0;
let paginaConfiguraciones = 1;
let filasConfiguraciones = [];
let totalPaginasConfiguraciones = 0;

function filtrarTabla() {
  if (filasOmitidas.length === 0) return;

  const indiceInicio = (paginaActual - 1) * elementosPorPagina;
  const indiceFin = indiceInicio + elementosPorPagina;

  filasOmitidas.forEach((fila, index) => {
    fila.style.display =
      index >= indiceInicio && index < indiceFin ? "" : "none";
  });
}

function generarPaginacion() {
  const containerPaginacion = document.getElementById("pagination-container");
  if (!containerPaginacion) return;
  containerPaginacion.textContent = "";

  // Botón Anterior
  if (paginaActual > 1) {
    const liAnterior = document.createElement("li");
    liAnterior.className = "page-item";
    const aAnterior = document.createElement("a");
    aAnterior.className = "page-link";
    aAnterior.href = "#";
    aAnterior.textContent = `\u2039 ${TRADUCCIONES_PAGINACION.anterior}`;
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
    aSiguiente.textContent = `${TRADUCCIONES_PAGINACION.siguiente} \u203a`;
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

function renderizarPaginacionConfiguraciones() {
  const container = document.getElementById("pagination-configuraciones");
  if (!container) return;
  container.textContent = "";
  for (let pagina = 1; pagina <= totalPaginasConfiguraciones; pagina++) {
    const item = document.createElement("li");
    item.className = `page-item${pagina === paginaConfiguraciones ? " active" : ""}`;
    const enlace = document.createElement(
      pagina === paginaConfiguraciones ? "span" : "a",
    );
    enlace.className = "page-link";
    enlace.textContent = pagina;
    if (pagina !== paginaConfiguraciones) {
      enlace.href = "#";
      enlace.addEventListener("click", (event) => {
        event.preventDefault();
        paginaConfiguraciones = pagina;
        mostrarConfiguraciones();
      });
    }
    item.appendChild(enlace);
    container.appendChild(item);
  }
}

function mostrarConfiguraciones() {
  const inicio = (paginaConfiguraciones - 1) * elementosPorPagina;
  filasConfiguraciones.forEach((fila, index) => {
    fila.style.display =
      index >= inicio && index < inicio + elementosPorPagina ? "" : "none";
  });
  renderizarPaginacionConfiguraciones();
}

document.addEventListener("DOMContentLoaded", () => {
  const tbodyTabla = document.getElementById("cuerpo-tabla");
  const tabla = document.getElementById("tabla-incidencias");

  if (tbodyTabla) {
    filasOmitidas = [...tbodyTabla.querySelectorAll("tr")];
    totalPaginas = Math.ceil(filasOmitidas.length / elementosPorPagina);
  }

  const urlParams = new URLSearchParams(window.location.search);
  paginaActual = parseInt(urlParams.get("id")) || 1;

  filtrarTabla();
  generarPaginacion();

  if (tabla) {
    tabla.addEventListener("click", function (event) {
      const fila = event.target.closest(".fila-clickable");
      if (fila) {
        const id = fila.getAttribute("data-id");
        window.location.href = `detalle_index.php?id=${id}`;
      }
    });
  }

  const cuerpoConfiguraciones = document.getElementById(
    "cuerpo-configuraciones",
  );
  const tablaConfiguraciones = document.getElementById("tabla-configuraciones");
  if (cuerpoConfiguraciones) {
    filasConfiguraciones = [
      ...cuerpoConfiguraciones.querySelectorAll(".fila-configuracion"),
    ];
    totalPaginasConfiguraciones = Math.ceil(
      filasConfiguraciones.length / elementosPorPagina,
    );
    mostrarConfiguraciones();
  }
  if (tablaConfiguraciones) {
    tablaConfiguraciones.addEventListener("click", (event) => {
      if (event.target.closest("form")) return;
      const fila = event.target.closest(".fila-configuracion");
      if (fila) {
        window.location.href = `configuracion_detalle.php?id=${fila.dataset.id}`;
      }
    });
  }
});
