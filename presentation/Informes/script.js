// USER_ID es embebido por PHP en Informes/index.php

document.addEventListener("DOMContentLoaded", () => {
  const botonCerrar = document.getElementById("user_info");

  botonCerrar.addEventListener("click", (event) => {
    event.preventDefault();

    if (USER_ID === "admin" || USER_ID === "coordinacion") {
      window.location.href = "../coordinacion/index.php";
    } else if (USER_ID === "dire") {
      window.location.href = "../direccion/index.php";
    } else {
      // Fallback: cualquier otro rol vuelve al login limpio
      window.location.href = "/proyectoAdmin/A.D.M.I.N/business/logout.php";
    }
  });
});
