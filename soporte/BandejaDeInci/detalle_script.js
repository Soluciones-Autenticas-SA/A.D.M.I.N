document.addEventListener("DOMContentLoaded", function () {
    const modalPopup = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
    const btnAceptar = document.getElementById('btnAceptar');
    const btnIrAsignadas = document.getElementById('btnIrAsignadas');

    btnAceptar.addEventListener('click', function () {
        modalPopup.show();
    });

    btnIrAsignadas.addEventListener('click', function () {
        modalPopup.hide();
        window.location.href = "../VerIncidencias/index.html"; 
    });
});
