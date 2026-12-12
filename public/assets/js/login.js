import { apiRequest } from "./api";

const formLogin = document.getElementById('form-login');
const alerta = document.getElementById('mostrar-alerta-login');

function mostrarAlerta(tipo, mensaje='danger'){
    alerta.className = `alert alert-${tipo}`;
    alerta.textContent = mensaje;
    alerta.classList.remove('d-none');
}

formLogin?.addEventListener('submit', async (e) =>{
    e.preventDefault();
    const credenciales = {
        correo: formLogin.correo.value.trim(),
        clave: formLogin.password.value.trim(),
    };
    try{
        await apiRequest('/api/login.php', {
            method: 'POST',
            body: credenciales,
        });
        formLogin.reset();
        window.location.href('/reportes.php');
    } catch(err){
        mostrarAlerta(err.error || 'No se pudo iniciar sesión');
    }
})