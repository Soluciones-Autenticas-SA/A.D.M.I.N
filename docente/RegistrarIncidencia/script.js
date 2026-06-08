
/* Hola tomi o santi, yo otra vez, ya saben, esta mierda me la dio gemini, anda joya, usenlo de referencia y despues me lo eliminan gracias, mirenlo si necesitan ayuda 
document.addEventListener('DOMContentLoaded', () => {
    
    // Inicializamos el modal de Bootstrap
    const modalExito = new bootstrap.Modal(document.getElementById('modalExito'));

    // 1. Monitorear cambios en el Select para mostrar/ocultar el "Otro"
    selectIncidencia.addEventListener('change', (e) => {
        if (e.target.value === 'Otro') {
            // Inyectamos un textarea estilizado con Bootstrap 5
            contenedorDescripcion.innerHTML = `
                <label for="detalleOtro" class="form-label fw-bold text-danger">Por favor, especifique el problema:</label>
                <textarea name="detalleOtro" id="detalleOtro" class="form-control" rows="4" placeholder="Describa brevemente lo ocurrido..." required></textarea>
            `;
        } else {
            // Si eligen cualquier otra cosa, vaciamos el contenedor
            contenedorDescripcion.innerHTML = '';
        }
    });
});
*/
    const selectIncidencia = document.getElementById('Incidencia');
    const contenedorDescripcion = document.getElementById('Descripcion');
    const formIncidencia = document.getElementById('incidenciaForm');
    const modalExito = new bootstrap.Modal(document.getElementById('modalExito'));

    // 2. Controlar el envío del Formulario
    formIncidencia.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Aquí harías tu envío de datos real
        
        // Mostramos el modal de éxito de Bootstrap
        modalExito.show();
    });

    // 3. Botón "Volver al Menú" dentro del modal
    document.getElementById('closePopup').addEventListener('click', () => {
        window.location.href = '../index.html'; 
    });

    // 4. Botón "Registrar Otra" dentro del modal
    document.getElementById('registrarOtra').addEventListener('click', () => {
        formIncidencia.reset(); // Limpia los campos
        contenedorDescripcion.innerHTML = ''; // Quita el textarea de 'Otro' si existía
        modalExito.hide(); // Cierra el modal para poder escribir otra
    });

