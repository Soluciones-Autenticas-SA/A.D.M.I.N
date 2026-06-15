const parametros = new URLSearchParams(window.location.search);
const usuario = parametros.get('user'); 

console.log(usuario); 

if (usuario === 'admin') {
    alert("Bienvenido Administrador");
} else if (usuario === 'dire') {
    alert("Bienvenido Director");
}
