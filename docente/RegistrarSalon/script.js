const checkbox = document.getElementById('Incidencia');

checkbox.addEventListener("change", function() {

    if (checkbox.checked) {
        window.location.href = "../RegistarIncidencia/index.html";
    }else {
        window.location.href = "../index.html";
    }

}); 