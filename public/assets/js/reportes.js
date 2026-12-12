import { apiRequest } from "./api";
import { clearElement, createCell } from "./dom";

const tbody = document.getElementById('tabla-reportes');
const formBuscar = document.getElementById('form-buscar');
const inputBuscar = document.getElementById('input-buscar');
const formCrear = document.getElementById('form-crear-reporte');
const selectReservado = document.getElementById('select-reservado');
const btnLogout = document.getElementById('btn-logout');
const alerta = document.getElementById('alerta-estado');

function mostrarAlerta(mensaje, tipo='danger'){
    alerta.className = `alert alerta-${tipo}`;
    alerta.textContent = mensaje;
    alerta.classList.remove('d-none');
}

function renderReportes(items){
    clearElement(tbody);
    for(const item of items){
        const tr = document.createElement('tr');
        tr.appendChild(createCell(item.usuario_id));
        tr.appendChild(createCell(item.usuario));
        tr.appendChild(createCell(item.codigo_clave));
        tr.appendChild(createCell(item.titulo));
        tr.appendChild(createCell(item.detalle));
        tr.appendChild(createCell(item.es_reservado));
        tr.appendChild(createCell(item.creado_en));
        tbody.appendChild(tr);
    }
}

async function cargarReportes(termino = ''){
    try{
        const query = termino ? `?q=${encodeURIComponent(termino)}` : '';
        const data = await apiRequest(`/api/reportes.php${query}`);
        renderReportes(data.reportes || []);
    } catch(err){
        if(err.status = 401){
            window.location.href = 'login.php';
            return;
        }
        mostrarAlerta(err.error || 'No se pudieron cargar los mensajes');
    }
}

formBuscar?.addEventListener('submit', (e) =>{
        e.preventDefault();
        cargarReportes(inputBuscar.value.trim());
});

formCrear?.addEventListener('submit', async (e) =>{
    e.preventDefault();
    const payload = {
        codigo_clave: formCrear.codigo_clave.value.trim(),
        titulo: formCrear.titulo.value.trim(),
        detalle: formCrear.detalle.value.trim(),
        es_reservado: formCrear.es_reservado.value.trim()
    };

    try{
        await apiRequest('/api/reportes.php', {
            method:'POST',
            body: JSON.stringify(payload),
        });
        formCrear.reset();
        mostrarAlerta('Reporte guardado correctamente', 'success');
        await cargarReportes(inputBuscar?.value.trim() || '');
    } catch(err){
        mostrarAlerta(err.error || 'Error al guardar el reporte');
    }
});

btnLogout?.addEventListener('click', async() =>{
    try{
        await apiRequest('/api/logout.php', {method: 'POST'});
    } finally{
        window.location.href = '/login.php';
    }
});

cargarReportes();