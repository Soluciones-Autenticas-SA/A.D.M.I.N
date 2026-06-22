const volverMenuBtn = document.getElementById("volver-menu");

volverMenuBtn.addEventListener("click", (e) => {
  e.preventDefault();
  if (sessionStorage.getItem("user_id") === "dire") {
    window.location.href = "../../direccion/index.html";
  } else if (sessionStorage.getItem("user_id") === "soporte") {
    window.location.href = "../index.html";
  }
});
