import { apiRequest } from './api.js';
import { clearElement, createCell } from './dom.js';

const tbody = document.getElementById('tabla-reportes');
const formBuscar = document.getElementById('form-buscar-reporte');
const formCrear = document.getElementById('form-crear-reporte');
const alerta = document.getElementById('mensaje-alerta');

function mostrarAlerta(mensaje, tipo = 'danger') {
    alerta.className = `alert alert-${tipo}`;
    alerta.textContent = mensaje;
}

function manejarError(error) {
    if (error.status === 401) {
        window.location.href = '/login.html';
        return;
    }
    mostrarAlerta(error.message || 'No se pudo completar la operación');
}

function renderReportes(items) {
    clearElement(tbody);
    for (const item of items) {
        const tr = document.createElement('tr');
        for (const value of [item.id, item.usuario, item.codigo_clave, item.titulo,
            item.detalle, item.es_reservado ? 'Sí' : 'No', item.creado_en]) {
            tr.appendChild(createCell(value));
        }
        tbody.appendChild(tr);
    }
    if (items.length === 0) mostrarAlerta('No hay reportes para estos filtros', 'info');
}

async function cargarReportes() {
    const params = new URLSearchParams({
        busqueda: formBuscar.elements.busqueda.value.trim(),
        fechaHasta: formBuscar.elements.fechaHasta.value,
    });
    const result = await apiRequest(`/api/reportes.php?${params}`);
    renderReportes(result.data);
}

formBuscar.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = formBuscar.querySelector('button');
    button.disabled = true;
    alerta.className = 'd-none';
    try {
        await cargarReportes();
    } catch (error) {
        manejarError(error);
    } finally {
        button.disabled = false;
    }
});

formCrear.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = formCrear.querySelector('[type="submit"]');
    button.disabled = true;
    try {
        await apiRequest('/api/reportes.php', {
            method: 'POST',
            body: JSON.stringify({
                codigo_clave: formCrear.elements.codigo_clave.value.trim(),
                titulo: formCrear.elements.titulo.value.trim(),
                detalle: formCrear.elements.detalle.value.trim(),
                es_reservado: formCrear.elements.es_reservado.checked,
            }),
        });
        formCrear.reset();
        mostrarAlerta('Reporte guardado correctamente. Los reservados solo los ve el administrador', 'success');
        await cargarReportes();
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

cargarReportes().catch(manejarError);
