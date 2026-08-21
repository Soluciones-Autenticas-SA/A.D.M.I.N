// El logout se maneja con href directo a logout.php en el HTML.

const solicitarBtn = document.getElementById("Solicitar");
const registrarBtn = document.getElementById("Registrar");

solicitarBtn.addEventListener("click", function () {
  window.location.href = "Servicio/index.php";
});

registrarBtn.addEventListener("click", function () {
  window.location.href = "RegistrarSalon/index.php";
});
