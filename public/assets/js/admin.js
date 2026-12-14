import { apiRequest } from './api.js';
import { clearElement, createCell } from './dom.js';

const tbody = document.getElementById('tabla-registros');
const formBuscar = document.getElementById('form-buscar-registro');
const alerta = document.getElementById('alerta-estado-registros');

function manejarError(error) {
    if (error.status === 401) {
        window.location.href = '/login.html';
        return;
    }
    alerta.className = 'alert alert-danger';
    alerta.textContent = error.message || 'No se pudo consultar la auditoría';
    if (error.status === 403) clearElement(tbody);
}

async function cargarRegistros() {
    const params = new URLSearchParams({
        accion: formBuscar.elements.accion.value.trim(),
        fechaHasta: formBuscar.elements.fechaHasta.value,
    });
    const result = await apiRequest(`/api/admin.php?${params}`);
    clearElement(tbody);
    for (const item of result.data) {
        const tr = document.createElement('tr');
        for (const value of [item.id, item.usuario, item.accion, item.fecha]) {
            tr.appendChild(createCell(value));
        }
        tbody.appendChild(tr);
    }
    alerta.className = result.data.length ? 'd-none' : 'alert alert-info';
    alerta.textContent = result.data.length ? '' : 'No hay registros para estos filtros';
}

formBuscar.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = formBuscar.querySelector('button');
    button.disabled = true;
    try {
        await cargarRegistros();
    } catch (error) {
        manejarError(error);
    } finally {
        button.disabled = false;
    }
});

document.getElementById('btn-logout').addEventListener('click', async () => {
    try {
        await apiRequest('/api/logout.php', { method: 'POST' });
        window.location.href = '/login.html';
    } catch (error) {
        manejarError(error);
    }
});

const badgeRol = document.getElementById('badge-rol');
const btnAbrirRecuperacion = document.getElementById('btn-abrir-recuperacion');
const formRecuperar = document.getElementById('form-recuperar-cuenta');
const msgRecuperacion = document.getElementById('mensaje-recuperacion');
const rolActual = sessionStorage.getItem('rol') || '';

if (badgeRol && rolActual) {
    badgeRol.textContent = rolActual;
    badgeRol.classList.remove('d-none');
}

if (btnAbrirRecuperacion && ['soporte', 'administrador'].includes(rolActual)) {
    btnAbrirRecuperacion.classList.remove('d-none');
}

if (formRecuperar) {
    formRecuperar.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = document.getElementById('btn-recuperar-cuenta');
        button.disabled = true;
        try {
            const res = await apiRequest('/api/recuperar.php', {
                method: 'POST',
                body: JSON.stringify({
                    usuario_id: Number(formRecuperar.elements.usuario_id.value),
                    codigo_recuperacion: formRecuperar.elements.codigo_recuperacion.value.trim(),
                    nueva_clave: formRecuperar.elements.nueva_clave.value,
                }),
            });
            formRecuperar.reset();
            msgRecuperacion.textContent = res.data?.message || 'Contraseña actualizada';
            msgRecuperacion.className = 'alert alert-success d-block py-2 px-3 mb-0';
        } catch (error) {
            msgRecuperacion.textContent = error.message || 'Error al restablecer contraseña';
            msgRecuperacion.className = 'alert alert-danger d-block py-2 px-3 mb-0';
        } finally {
            button.disabled = false;
        }
    });
}

cargarRegistros().catch(manejarError);
