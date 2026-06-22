const solicitarBtn = document.getElementById("Solicitar");
const registrarBtn = document.getElementById("Registrar");
const logoutBtn = document.getElementById("btnLogout");

logoutBtn.addEventListener("click", function () {
  sessionStorage.removeItem("user_id");
  window.location.href = "../login/index.html";
});

solicitarBtn.addEventListener("click", function () {
  window.location.href = "Servicio/index.html";
});

registrarBtn.addEventListener("click", function () {
  window.location.href = "RegistrarSalon/index.html";
});
