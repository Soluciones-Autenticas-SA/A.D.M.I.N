// USER_ID es embebido por PHP en InfoIncidencias/index.php como:
//   <script>const USER_ID = "<?= htmlspecialchars($_SESSION['user_id']) ?>";</script>

const volverMenuBtn = document.getElementById("volver-menu");

volverMenuBtn.addEventListener("click", (e) => {
  e.preventDefault();
  if (USER_ID === "dire") {
    window.location.href = "../../direccion/index.php";
  } else if (
    USER_ID === "soporte" ||
    USER_ID === "admin" ||
    USER_ID === "coordinacion"
  ) {
    window.location.href = "../index.php";
  }
});
