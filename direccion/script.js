const salir = document.getElementById("logoutBtn");

salir.addEventListener("click", (e) => {
  e.preventDefault();
  sessionStorage.removeItem("user_id");
  window.location.href = "../login/index.html";
});
