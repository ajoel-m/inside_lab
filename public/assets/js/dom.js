export function clearElement(el){
    el.replaceChildren();
}

export function createCell(text){
    const td = document.createElement('td');
    td.textContent = text ?? '';
    return td;
}
