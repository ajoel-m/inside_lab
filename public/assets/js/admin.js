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

cargarRegistros().catch(manejarError);
