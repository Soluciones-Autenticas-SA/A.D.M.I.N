const tabla = document.getElementById('tabla-incidencias-asignadas');

tabla.addEventListener('click', function (event) { 
    const fila = event.target.closest('.fila-clickable');
    if (fila) {
        const id = fila.getAttribute('data-id');
        window.location.href = `detalle_index.html?id=${id}`;
    }
});
