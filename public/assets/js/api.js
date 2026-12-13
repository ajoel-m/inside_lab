let csrfPromise = null;

export async function apiRequest(url, options = {}) {
    const method = (options.method || 'GET').toUpperCase();
    const headers = new Headers(options.headers);
    headers.set('Accept', 'application/json');
    if (options.body !== undefined) {
        headers.set('Content-Type', 'application/json');
    }
    if (!['GET', 'HEAD', 'OPTIONS'].includes(method)) {
        csrfPromise ??= apiRequest('/api/csrf.php').then((result) => result.data.csrf_token);
        try {
            headers.set('X-CSRF-Token', await csrfPromise);
        } catch (error) {
            csrfPromise = null;
            throw error;
        }
    }
    const response = await fetch(url, {
        ...options,
        method,
        credentials: 'same-origin',
        cache: 'no-store',
        headers,
    });
    let data;
    try {
        data = await response.json();
    } catch {
        throw new Error('Respuesta inválida del servidor');
    }
    if (!response.ok || data?.ok !== true) {
        if (response.status === 403) csrfPromise = null;
        const error = new Error(data?.error || `Error HTTP ${response.status}`);
        error.status = response.status;
        throw error;
    }
    if (method === 'POST' && /\/(login|logout)\.php(?:\?|$)/.test(url)) {
        csrfPromise = null;
    }
    return data;
}
