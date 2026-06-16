
/* SANTIAGO O TOMAS esta mierda me la dio gemini, anda joya, lo unico que hace es desabilitar weas y asi, mirenlo si necesitan ayuda
document.addEventListener('DOMContentLoaded', () => {
    
    // --- ELEMENTOS PARA LA SELECCIÓN DINÁMICA DE SALONES ---
    const selectTipoSalon = document.getElementById('Salon');
    const subSalonSelectDiv = document.getElementById('subSalonSelect');

    // Datos simulados de salones
    const opcionesSalones = {
        'TR': ['Taller A (Mecánica)', 'Taller B (Carpintería)', 'Taller C (Electricidad)'],
        'Lab': ['Laboratorio 1 (Química)', 'Laboratorio 2 (Física)', 'Laboratorio 3 (Informática)', 'Laboratorio 4 (Biología)']
    };

    selectTipoSalon.addEventListener('change', (e) => {
        const tipoSeleccionado = e.target.value;
        
        if (!tipoSeleccionado) {
            // Si vuelve a "Seleccione un tipo", deshabilitamos el campo
            subSalonSelectDiv.innerHTML = `<select class="form-select" disabled><option>Seleccione tipo primero...</option></select>`;
            return;
        }

        // Creamos el nuevo select con estilos de Bootstrap 5
        let htmlNuevoSelect = `<select name="SalonEspecifico" id="SalonEspecifico" class="form-select" required>`;
        htmlNuevoSelect += `<option value="">Seleccione el número/letra...</option>`;
        
        opcionesSalones[tipoSeleccionado].forEach(salon => {
            htmlNuevoSelect += `<option value="${salon}">${salon}</option>`;
        });
        htmlNuevoSelect += `</select>`;

        // Reemplazamos el contenido dentro del contenedor de forma limpia
        subSalonSelectDiv.innerHTML = htmlNuevoSelect;
    });


    // --- ELEMENTOS PARA LA SELECCIÓN DINÁMICA DE GRUPOS ---
    const selectAnio = document.getElementById('selectAnio');
    const subGrupoSelectDiv = document.getElementById('subGrupoSelect');

    // Datos simulados de grupos por año
    const opcionesGrupos = {
        'primero': ['1° A', '1° B', '1° C'],
        'segundo': ['2° A', '2° B'],
        'tercero': ['3° A', '3° B', '3° C', '3° D']
    };

    selectAnio.addEventListener('change', (e) => {
        const anioSeleccionado = e.target.value;

        if (!anioSeleccionado) {
            subGrupoSelectDiv.innerHTML = `<select class="form-select" disabled><option>Año...</option></select>`;
            return;
        }

        // Creamos el select para grupos con estilos de Bootstrap 5
        let htmlNuevoSelect = `<select name="GrupoEspecifico" id="GrupoEspecifico" class="form-select" required>`;
        htmlNuevoSelect += `<option value="">Grupo...</option>`;
        
        opcionesGrupos[anioSeleccionado].forEach(grupo => {
            htmlNuevoSelect += `<option value="${grupo}">${grupo}</option>`;
        });
        htmlNuevoSelect += `</select>`;

        subGrupoSelectDiv.innerHTML = htmlNuevoSelect;
    });


    // --- CAPTURA DEL ENVÍO DEL FORMULARIO (SUBMIT) ---
    const formRegistro = document.getElementById('formRegistro');

    formRegistro.addEventListener('submit', (e) => {
        e.preventDefault(); // Evitamos que la página se recargue inmediatamente

        // Recolectamos todos los datos de manera fácil
        const formData = new FormData(formRegistro);
        
        // Convertimos los datos a un objeto plano para leerlos cómodamente
        const datosRegistro = Object.fromEntries(formData.entries());
        
        // Nota: Como los botones de radio se gestionan automáticamente, 
        // capturará el valor del que esté "checked" (Matutino, Vespertino o Nocturno).
        datosRegistro.Incidencia = document.getElementById('Incidencia').checked ? 'Sí' : 'No';

        console.log("Datos listos para enviar a la Base de Datos o API:", datosRegistro);

        // Mensaje de éxito simulado
        alert(`¡Registro completado con éxito para la asignatura de ${datosRegistro.Asignatura}!`);
        
        // Redireccionamos al menú principal
        window.location.href = '../index.html';
    });
});
 */
