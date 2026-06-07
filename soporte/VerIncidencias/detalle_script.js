const btnEliminar = document.getElementById('btn-eliminar');
const modalConfirmacion = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
const btnResuelto = document.getElementById('btn-resuelto');

btnEliminar.addEventListener('click', function () { 
    modalConfirmacion.show();
});

const btnConfirmar = document.getElementById('btnConfirmar');
btnConfirmar.addEventListener('click', function() {
    alert("Incidencia eliminada con éxito");
    window.location.href = "../VerIncidencias/index.html"; 
});

const btnCancelar = document.getElementById('btnCancelar');
btnCancelar.addEventListener('click', function() {
    modalConfirmacion.hide();
});

btnResuelto.addEventListener('click', async function() {
    alert("Abriendo formulario para marcar como resuelto...");
    await new Promise(resolve => setTimeout(resolve, 1000)); // Simula la espera de abrir el formulario
    window.location.href = "FormIncidencias/index.html"; 
});