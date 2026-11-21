// public/assets/js/live-search.js -- live search on the price list page
// Debounce (wait until typing pauses) + AbortController (cancel the old request).

(function () {
    const form = document.getElementById('serviceSearchForm');
    const input = document.getElementById('serviceSearch');
    const results = document.getElementById('serviceResults');
    const status = document.getElementById('searchStatus');
    if (!form || !input || !results || !status) return;

    const apiUrl = results.dataset.api;       // e.g. /.../index.php?route=api-services
    const bookUrl = results.dataset.book;
    let timer = null;
    let controller = null;

    function formatMoney(amount) {
        return Number(amount).toLocaleString('en-US') + ' RWF';
    }

    // Build cards with textContent (never innerHTML), so service names cannot inject HTML
    function buildCard(service) {
        const card = document.createElement('article');
        card.className = 'service-card';

        const title = document.createElement('h3');
        title.textContent = service.name;

        const price = document.createElement('p');
        price.className = 'service-price';
        price.textContent = formatMoney(service.price);

        const duration = document.createElement('p');
        duration.className = 'muted';
        duration.textContent = service.duration_minutes + ' minutes';

        const link = document.createElement('a');
        link.className = 'btn btn-outline btn-sm';
        link.href = bookUrl + (bookUrl.includes('?') ? '&' : '?') + 'service_id=' + encodeURIComponent(service.service_id);
        link.textContent = 'Book this';

        card.append(title, price, duration, link);
        return card;
    }

    function showStatus(message, isError) {
        status.textContent = message;
        status.classList.toggle('error-text', isError);
        status.classList.toggle('muted', !isError);
    }

    async function runSearch() {
        const query = input.value.trim();
        controller?.abort();                          // cancel the previous request
        const mine = new AbortController();
        controller = mine;

        results.classList.add('is-loading');
        showStatus('Searching...', false);

        try {
            const result = await apiGet(apiUrl + '&q=' + encodeURIComponent(query), { signal: mine.signal });
            if (result.data.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'muted empty-state';
                empty.textContent = 'No services match "' + query + '".';
                results.replaceChildren(empty);
                showStatus('0 services found.', false);
            } else {
                results.replaceChildren(...result.data.map(buildCard));
                showStatus(result.meta.count + (result.meta.count === 1 ? ' service found.' : ' services found.'), false);
            }
        } catch (error) {
            if (error.name === 'AbortError') return;  // ignore: a newer search is running
            showStatus(error.message, true);
        } finally {
            if (controller === mine) results.classList.remove('is-loading');   // only the latest request clears it
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(runSearch, 300);
    });

    // Pressing Enter or the Search button: search now, without reloading the page
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        clearTimeout(timer);
        runSearch();
    });
})();
