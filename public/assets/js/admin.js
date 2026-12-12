import { apiRequest} from "./api.js";
import { createCell, clearElement } from "./dom";

const tbody = document.getElementById('tabla-registros');
const formBuscar = document.getElementById('form-buscar-registro');
const btnLogout = document.getElementById('btn-logout');
const alerta = document.getElementById('alerta-estado-registros');

function mostrarAlerta(mensaje, tipo ='danger'){
    alerta.className = `alert alert-${tipo}`;
    alerta.textContent = mensaje ??'';
    alerta.classList.remove('d-none');
}

function renderRegistros(items){
    clearElement(tbody);
    for (const item of items){
        const tr = document.createElement('tr');
        tr.appendChild(createCell(item.usuario_id));
        tr.appendChild(createCell(item.usuario));
        tr.appendChild(createCell(item.accion));
        tr.appendChild(createCell(item.fecha));
        tbody.appendChild(tr);
    }
}

btnLogout?.addEventListener('click', async() =>{
    try{
        await apiRequest('/api/logout.php', {method: 'POST'});
    } finally{
        window.location.href = '/login.php';
    }
});
