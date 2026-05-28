const popup = document.getElementById("popup");
const closePopupBtn = document.getElementById("closePopup");
const registrarOtraBtn = document.getElementById("registrarOtra");
const form = document.getElementById("incidenciaForm");

// Al enviar el formulario
form.addEventListener("submit", function(event) {
    event.preventDefault(); 
    popup.showModal();      
});

// Botón Cerrar (Vuelve a la página principal)
closePopupBtn.addEventListener("click", function() {
    popup.close();
    window.location.href = "../index.html";
});

// Botón Registrar Otra (Limpia los campos sin recargar la página)
registrarOtraBtn.addEventListener("click", function() {
    popup.close();
    form.reset();
});
