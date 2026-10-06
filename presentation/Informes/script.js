// USER_ID es embebido por PHP en Informes/index.php

document.addEventListener("DOMContentLoaded", async () => {
  // Manejo del botón volver según rol
  const botonCerrar = document.getElementById("user_info");
  if (botonCerrar) {
    botonCerrar.addEventListener("click", (event) => {
      event.preventDefault();
      if (USER_ID === "coordinacion") {
        window.location.href = "../coordinacion/index.php";
      } else if (USER_ID === "dire") {
        window.location.href = "../direccion/index.php";
      } else {
        // Fallback: cualquier otro rol vuelve al login limpio
        window.location.href = "../../business/logout.php";
      }
    });
  }
  // Config global de las fuentes para Chart.js
  Chart.defaults.font.family = "Glacial Indifference, sans-serif";
  Chart.defaults.responsive = true;
  Chart.defaults.maintainAspectRatio = false;

  //Cargar datos desde la base de datos
  try {
    const respuesta = await fetch("../../business/obtener_metricas.php");
    if (!respuesta.ok) {
      throw new Error("Error al obtener las métricas del servidor");
    }
    const metricas = await respuesta.json();
    inicializarGraficos(metricas);
    renderizarTurnos(metricas.turnos);
  } catch (error) {
    console.error("Fallo la carga de datos para los gráficos:", error);
  }
});
function inicializarGraficos(datos) {
  // Grafico de linea
  const grafLinea = document.getElementById("chartTiempos");
  if (grafLinea) {
    new Chart(grafLinea, {
      type: "line",
      data: {
        labels: datos.tiempos.labels, // Vienen de PHP
        datasets: [
          {
            label: "Horas promedio",
            data: datos.tiempos.valores,
            borderColor: "#91c6ff",
            backgroundColor: "rgba(13, 110, 253, 0.15)",
            tension: 0.35,
            fill: true,
            pointRadius: 4,
          },
        ],
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            title: { display: true, text: "Horas" },
          },
        },
      },
    });
  }

  // Torta
  const grafTorta = document.getElementById("chartDistribucion");
  if (grafTorta) {
    new Chart(grafTorta, {
      type: "doughnut",
      data: {
        labels: datos.distribucion.labels,
        datasets: [
          {
            data: datos.distribucion.valores,
            backgroundColor: [
              "#0d6efd",
              "#e607a3",
              "#ffc107",
              "#6e010c",
              "#6f42c1",
            ],
            hoverOffset: 6,
          },
        ],
      },
      options: {
        plugins: {
          legend: { position: "bottom" },
        },
      },
    });
  }

  // Barra
  const grafBarras = document.getElementById("chartErrores");
  if (grafBarras) {
    new Chart(grafBarras, {
      type: "bar",
      data: {
        labels: datos.errores.labels,
        datasets: [
          {
            label: "Cantidad de reportes",
            data: datos.errores.valores,
            backgroundColor: "#10d5fc",
            borderColor: "#1fffc0",
            borderWidth: 1,
            borderRadius: 6,
          },
        ],
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 },
          },
        },
        plugins: {
          legend: { display: false },
        },
      },
    });
  }
}

function renderizarTurnos(turnos) {
  const lista = document.querySelector(".list-group");
  if (!lista) return;

  lista.replaceChildren();
  if (!turnos || turnos.length === 0) {
    const vacio = document.createElement("li");
    vacio.className = "list-group-item text-muted";
    vacio.textContent = "Sin datos de turnos.";
    lista.appendChild(vacio);
    return;
  }

  turnos.forEach(({ label, total }, index) => {
    const item = document.createElement("li");
    item.className =
      "list-group-item d-flex justify-content-between align-items-center";
    item.textContent = label;
    const badge = document.createElement("span");
    badge.className = `badge ${index === 0 ? "bg-danger" : index === 1 ? "bg-warning" : "bg-info"} rounded-pill`;
    badge.textContent = total;
    item.appendChild(badge);
    lista.appendChild(item);
  });
}
