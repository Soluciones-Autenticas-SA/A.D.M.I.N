const login = document.getElementById('loginButton');

login.addEventListener('click', function(event) {
    event.preventDefault();
    const username = document.getElementById('usuario').value;
    const password = document.getElementById('contraseña').value;

    if (username === 'docente' && password === 'docente123') {
        alert('Login exitoso');
        window.location.href = '../docente/index.html';
    } else {
        alert('Credenciales incorrectas');
    }

    if (username === 'soporte' && password === 'soporte123') {
        alert('Login exitoso');
        window.location.href = '../soporte/index.html';
    } else {
        alert('Credenciales incorrectas');
    }
}); 