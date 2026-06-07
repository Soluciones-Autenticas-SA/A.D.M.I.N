const BtnGestionar = document.getElementById('BtnGestionar');
const BtnInformes = document.getElementById('BtnInformes');
const BtnGestionarIncidencias = document.getElementById('BtnGestionarIncidencias');

BtnGestionar.addEventListener('click', () => {
    window.location.href = 'GestionUsers/index.html';
});

BtnInformes.addEventListener('click', () => {
    window.location.href = 'Informes/index.html';
});

BtnGestionarIncidencias.addEventListener('click', () => {
    window.location.href = 'GestionIncidencias/index.html';
});