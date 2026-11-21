// public/assets/js/api.js -- one shared fetch wrapper (Day 9)
// Every API call uses it, so "success" always means the same thing.

async function apiGet(url, options = {}) {
    let response;
    try {
        response = await fetch(url, { headers: { Accept: 'application/json' }, ...options });
    } catch (error) {
        if (error.name === 'AbortError') throw error;           // a newer request replaced this one
        throw new Error('Network error. Please check your connection and try again.');
    }

    let body;
    try {
        body = await response.json();
    } catch (error) {
        throw new Error('The server sent an invalid response.');
    }

    // fetch() does not reject on 400/404/500, so we must check response.ok ourselves
    if (!response.ok) throw new Error(body.message || 'Request failed (' + response.status + ').');
    return body;
}
