const tabla = document.getElementById("tabla-incidencias-asignadas");
const btnLogout = document.getElementById("btnLogout");

tabla.addEventListener("click", function (event) {
  const fila = event.target.closest(".fila-clickable");
  if (fila) {
    const id = fila.getAttribute("data-id");
    window.location.href = `detalle_index.html?id=${id}`;
  }
});

btnLogout.addEventListener("click", (e) => {
  e.preventDefault();
  sessionStorage.removeItem("user_id");
  window.location.href = "../../login/index.html";
});
1;
