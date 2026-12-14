import { apiRequest } from './api.js';

const formLogin = document.getElementById('form-login');
const alerta = document.getElementById('mostrar-alerta-login');

formLogin.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = formLogin.querySelector('[type="submit"]');
    button.disabled = true;
    try {
        const res = await apiRequest('/api/login.php', {
            method: 'POST',
            body: JSON.stringify({
                correo: formLogin.elements.correo.value.trim(),
                password: formLogin.elements.password.value,
            }),
        });
        sessionStorage.setItem('rol', res?.data?.user?.rol || '');
        window.location.href = '/reportes.html';
    } catch (error) {
        alerta.className = 'alert alert-danger';
        alerta.textContent = error.message || 'No se pudo iniciar sesión';
    } finally {
        button.disabled = false;
    }
});
