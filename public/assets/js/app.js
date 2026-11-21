// public/assets/js/app.js -- mobile menu and client-side form validation
// Remember: this is only for fast feedback. The server validates everything again.

// ----- Mobile menu -----
const menuToggle = document.getElementById('menuToggle');
const mainNav = document.getElementById('mainNav');
if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
        const open = mainNav.classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', String(open));
    });
}

// ----- Form validation -----
function showError(form, field, message) {
    const input = form.elements[field];
    const holder = form.querySelector('[data-error-for="' + field + '"]');
    if (holder) holder.textContent = message;
    if (input) input.classList.toggle('input-invalid', message !== '');
}

const rules = {
    login(form) {
        const errors = {};
        if (!/^\S+@\S+\.\S+$/.test(form.email.value.trim())) errors.email = 'Enter a valid email address.';
        if (form.password.value === '') errors.password = 'Password is required.';
        return errors;
    },
    technician(form) {
        const errors = {};
        const name = form.full_name.value.trim();
        if (name.length < 2 || name.length > 100) errors.full_name = 'Full name must be between 2 and 100 characters.';
        const phone = form.phone.value.replace(/\s+/g, '');
        if (phone !== '' && !/^\+?[0-9]{9,15}$/.test(phone)) errors.phone = 'Enter a valid phone number (9 to 15 digits).';
        if (form.specialization.value.trim().length > 100) errors.specialization = 'Specialization must be 100 characters or fewer.';
        return errors;
    },
    service(form) {
        const errors = {};
        const name = form.name.value.trim();
        if (name.length < 2 || name.length > 100) errors.name = 'Service name must be between 2 and 100 characters.';
        const price = form.price.value.trim();
        if (price === '' || isNaN(price) || Number(price) < 0) errors.price = 'Price must be a number, 0 or more.';
        const duration = Number(form.duration_minutes.value);
        if (!Number.isInteger(duration) || duration < 5 || duration > 480) errors.duration_minutes = 'Duration must be a whole number between 5 and 480 minutes.';
        return errors;
    },
    appointment(form) {
        const errors = {};
        const name = form.client_name.value.trim();
        if (name.length < 2 || name.length > 100) errors.client_name = 'Name must be between 2 and 100 characters.';
        const phone = form.client_phone.value.replace(/\s+/g, '');
        if (phone === '') errors.client_phone = 'Phone number is required.';
        else if (!/^\+?[0-9]{9,15}$/.test(phone)) errors.client_phone = 'Enter a valid phone number (9 to 15 digits).';
        if (form.service_id.value === '') errors.service_id = 'Please choose a service.';
        if (form.tech_id.value === '') errors.tech_id = 'Please choose a technician.';
        if (form.appointment_time.value === '') errors.appointment_time = 'Choose a date and time.';
        else if (!form.querySelector('#status') && new Date(form.appointment_time.value) <= new Date())
            errors.appointment_time = 'Appointments cannot be booked in the past.';
        return errors;
    },
    user(form) {
        const errors = {};
        const editing = form.dataset.editing === '1';
        if (!/^[A-Za-z0-9_]{3,30}$/.test(form.username.value.trim()))
            errors.username = 'Username must be 3-30 characters: letters, numbers or underscore.';
        if (!/^\S+@\S+\.\S+$/.test(form.email.value.trim())) errors.email = 'Enter a valid email address.';
        const phone = form.phone.value.replace(/\s+/g, '');
        if (phone !== '' && !/^\+?[0-9]{9,15}$/.test(phone)) errors.phone = 'Enter a valid phone number (9 to 15 digits).';
        const pw = form.password.value;
        if (pw === '' && !editing) errors.password = 'Password is required.';
        else if (pw !== '' && pw.length < 8) errors.password = 'Password must be at least 8 characters.';
        else if (pw !== '' && (!/[A-Za-z]/.test(pw) || !/[0-9]/.test(pw))) errors.password = 'Password must contain a letter and a number.';
        return errors;
    },
    register(form) {
        const errors = {};
        if (!/^[A-Za-z0-9_]{3,30}$/.test(form.username.value.trim()))
            errors.username = 'Username must be 3-30 characters: letters, numbers or underscore.';
        if (!/^\S+@\S+\.\S+$/.test(form.email.value.trim())) errors.email = 'Enter a valid email address.';
        const phone = form.phone.value.replace(/\s+/g, '');
        if (phone !== '' && !/^\+?[0-9]{9,15}$/.test(phone)) errors.phone = 'Enter a valid phone number (9 to 15 digits).';
        const pw = form.password.value;
        if (pw.length < 8) errors.password = 'Password must be at least 8 characters.';
        else if (!/[A-Za-z]/.test(pw) || !/[0-9]/.test(pw)) errors.password = 'Password must contain a letter and a number.';
        if (form.password_confirm.value !== pw) errors.password_confirm = 'Passwords do not match.';
        return errors;
    }
};

document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const errors = rules[form.dataset.validate](form);
        const fields = form.querySelectorAll('[data-error-for]');
        fields.forEach((holder) => showError(form, holder.dataset.errorFor, errors[holder.dataset.errorFor] || ''));
        if (Object.keys(errors).length > 0) {
            event.preventDefault();               // stop the submit, show messages
        }
    });
});

// ----- Confirmation before deleting (forms with data-confirm) -----
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// ----- Booking form: show the selected service's price, duration and end time -----
const bookingForm = document.getElementById('appointmentForm');
if (bookingForm) {
    const serviceSelect = bookingForm.elements['service_id'];
    const timeInput = bookingForm.elements['appointment_time'];
    const infoBox = document.getElementById('serviceInfo');

    function pad(n) { return String(n).padStart(2, '0'); }

    function updateServiceInfo() {
        const option = serviceSelect.options[serviceSelect.selectedIndex];
        if (!option || option.value === '') { infoBox.hidden = true; return; }
        const minutes = Number(option.dataset.duration);
        let text = 'Price: ' + option.dataset.price + '  |  Duration: ' + minutes + ' minutes';
        if (timeInput.value !== '') {
            const start = new Date(timeInput.value);
            if (!isNaN(start)) {
                const end = new Date(start.getTime() + minutes * 60000);
                text += '  |  Ends at ' + pad(end.getHours()) + ':' + pad(end.getMinutes());
            }
        }
        infoBox.textContent = text;
        infoBox.hidden = false;
    }

    serviceSelect.addEventListener('change', updateServiceInfo);
    timeInput.addEventListener('input', updateServiceInfo);
    updateServiceInfo();

    // Clients cannot pick a time in the past (the server checks this again)
    if (!bookingForm.querySelector('#status')) {
        const now = new Date();
        timeInput.min = now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate())
                      + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
    }
}
