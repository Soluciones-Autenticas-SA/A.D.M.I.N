const BtnGestionar = document.getElementById("BtnGestionar");
const BtnInformes = document.getElementById("BtnInformes");
const BtnGestionarIncidencias = document.getElementById(
  "BtnGestionarIncidencias",
);
const salir = document.getElementById("logoutBtn");

salir.addEventListener("click", (e) => {
  e.preventDefault();
  sessionStorage.removeItem("user_id");
  window.location.href = "../login/index.html";
});

BtnGestionar.addEventListener("click", () => {
  window.location.href = "GestionUsers/index.html";
});

BtnInformes.addEventListener("click", () => {
  window.location.href = "../Informes/index.html";
});

BtnGestionarIncidencias.addEventListener("click", () => {
  window.location.href = "../soporte/index.html";
});
