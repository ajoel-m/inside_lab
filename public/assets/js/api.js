export async function apiRequest(url, options={}){
    const headers = {
        'Accept': 'application/json',
        ...(options.body ? {'Content-Type': 'application/json'}: {}),
        ...(options.headers || {}),
    };

    const response = await fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers
    });

    let data = null;
    try{
        data = await response.json();
    }catch{
        data = null;
    }

    if(!!response.ok){
        const error = new Error(data?.error || `Error HTTP ${response.status}`);
        error.status = response.status;
        error.data = data;
        throw error;
    }

    return data;
}