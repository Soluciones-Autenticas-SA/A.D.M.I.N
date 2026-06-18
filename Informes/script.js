const userType = document.getElementById("user-info");

document.addEventListener("DOMContentLoaded", () => {
  const botonCerrar = document.getElementById("user_info");

  botonCerrar.addEventListener("click", (event) => {
    event.preventDefault();

    const userId = sessionStorage.getItem("user_id");

    if (userId === "admin") {
      window.location.href = "../cordinacion/index.html";
    } else if (userId === "dire") {
      window.location.href = "../direccion/index.html";
    }
  });
});
