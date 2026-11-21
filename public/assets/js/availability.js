// public/assets/js/availability.js -- "find free times" on the booking form
// Asks the JSON API which start times are free, and lets the user click one.

(function () {
    const form = document.getElementById('appointmentForm');
    const panel = document.getElementById('availability');
    if (!form || !panel) return;

    const techSelect = form.elements['tech_id'];
    const serviceSelect = form.elements['service_id'];
    const timeInput = form.elements['appointment_time'];
    const dateInput = document.getElementById('availabilityDate');
    const message = panel.querySelector('.slots-message');
    const chips = panel.querySelector('.slots');
    const apiUrl = panel.dataset.api;
    const editId = form.elements['id'] ? form.elements['id'].value : '';   // set only when an admin edits
    let controller = null;

    function pad(n) { return String(n).padStart(2, '0'); }
    function todayText() {
        const d = new Date();
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function show(text, isError) {
        message.textContent = text;
        message.classList.toggle('error-text', isError);
        message.classList.toggle('muted', !isError);
    }

    function chooseSlot(time, button) {
        timeInput.value = dateInput.value + 'T' + time;
        timeInput.dispatchEvent(new Event('input', { bubbles: true }));    // refresh the price/end-time box
        chips.querySelectorAll('.chip').forEach((c) => c.classList.remove('selected'));
        button.classList.add('selected');
        const holder = form.querySelector('[data-error-for="appointment_time"]');
        if (holder) holder.textContent = '';
    }

    async function loadSlots() {
        controller?.abort();
        chips.replaceChildren();

        if (!techSelect.value || !serviceSelect.value || !dateInput.value) {
            show('Choose a technician, a service and a date to see free times.', false);
            return;
        }
        if (dateInput.value < todayText()) {
            show('Free times are shown for today and future dates only.', false);
            return;
        }

        const mine = new AbortController();
        controller = mine;
        show('Checking free times...', false);

        let url = apiUrl + '&tech_id=' + encodeURIComponent(techSelect.value)
                + '&service_id=' + encodeURIComponent(serviceSelect.value)
                + '&date=' + encodeURIComponent(dateInput.value);
        if (editId) url += '&exclude=' + encodeURIComponent(editId);

        try {
            const result = await apiGet(url, { signal: mine.signal });
            if (result.data.length === 0) {
                show('No free times on this date. Try another date or technician.', false);
                return;
            }
            show(result.meta.count + ' free start times. Click one to choose it.', false);
            result.data.forEach((time) => {
                const button = document.createElement('button');
                button.type = 'button';                 // must not submit the form
                button.className = 'chip';
                button.textContent = time;
                button.addEventListener('click', () => chooseSlot(time, button));
                chips.append(button);
            });
        } catch (error) {
            if (error.name === 'AbortError') return;
            show(error.message, true);
        }
    }

    // Start with the date of an existing time (edit form or after a validation error)
    if (timeInput.value.length >= 10) dateInput.value = timeInput.value.slice(0, 10);
    if (form.dataset.validate === 'appointment' && !form.querySelector('#status')) dateInput.min = todayText();

    techSelect.addEventListener('change', loadSlots);
    serviceSelect.addEventListener('change', loadSlots);
    dateInput.addEventListener('change', loadSlots);
    loadSlots();
})();
