const solicitarBtn = document.getElementById('Solicitar');
const registrarBtn = document.getElementById('Registrar');

solicitarBtn.addEventListener('click', function() {
    window.location.href = 'Servicio/index.html';
});

registrarBtn.addEventListener('click', function() {
    window.location.href = 'RegistrarSalon/index.html';
}); 