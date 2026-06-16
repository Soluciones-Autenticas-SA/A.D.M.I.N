const login = document.getElementById('loginButton');

login.addEventListener('click', function(event) {
    event.preventDefault();
    const username = document.getElementById('usuario').value;
    const password = document.getElementById('contraseña').value;

    if (username === 'docente' && password === 'docente123') {
        alert('Login exitoso');
        window.location.href = '../docente/index.html';
    } else if (username === 'soporte' && password === 'soporte123') {
        alert('Login exitoso');
        window.location.href = '../soporte/VerIncidencias/index.html';
    } else if (username === 'admin' && password === 'admin123') {
        alert('Login exitoso');
        window.location.href = '../Informes/index.html?user=admin';
    } else if (username === 'dire' && password === 'dire123') {
        alert('Login exitoso');
        window.location.href = '../Informes/index.html?user=dire';
    } else {
        alert('Credenciales incorrectas');
    }
});