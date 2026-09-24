const botonEliminar = document.getElementById("btn-eliminar");
const formularioEliminar = document.getElementById("form-eliminar");
const modalConfirmacion = new bootstrap.Modal(
    document.getElementById("modalConfirmacion"),
);

botonEliminar.addEventListener("click", () => modalConfirmacion.show());

document.getElementById("btnConfirmar").addEventListener("click", () => {
    formularioEliminar.submit();
});

document.getElementById("btnCancelar").addEventListener("click", () => {
    modalConfirmacion.hide();
});