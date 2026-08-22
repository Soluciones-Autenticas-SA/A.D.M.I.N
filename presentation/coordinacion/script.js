// El logout se maneja con href directo a logout.php en el HTML.
// Este script solo gestiona la navegación interna del panel.

const BtnGestionar = document.getElementById("BtnGestionar");
const BtnInformes = document.getElementById("BtnInformes");
const BtnGestionarIncidencias = document.getElementById("BtnGestionarIncidencias");

BtnGestionar.addEventListener("click", () => {
  window.location.href = "GestionUsers/index.php";
});

BtnInformes.addEventListener("click", () => {
  window.location.href = "../Informes/index.php";
});

BtnGestionarIncidencias.addEventListener("click", () => {
  window.location.href = "../soporte/index.php";
});
