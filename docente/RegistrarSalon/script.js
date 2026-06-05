const form = document.getElementById('formRegistro');

form.addEventListener('submit', function(event) {
    event.preventDefault();
    const incidencia = document.getElementById('Incidencia').checked;
    if (incidencia) {
        window.location.href = "../RegistarIncidencia/index.html";
    }else {
        window.location.href = "../index.html";
    }
});