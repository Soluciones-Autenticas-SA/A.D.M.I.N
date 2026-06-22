const btnLogout = document.getElementById("btnLogout");

btnLogout.addEventListener("click", (e) => {
  e.preventDefault();
  sessionStorage.removeItem("user_id");
  window.location.href = "../login/index.html";
});
