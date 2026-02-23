document.addEventListener('DOMContentLoaded', () => {
    initContactMessageCounter();
    initContactAjaxSubmit();
});

function initContactMessageCounter() {
    const message = document.getElementById('message');
    const counter = document.getElementById('messageCount');

    if (!message || !counter) {
        return;
    }

    const updateCounter = () => {
        counter.textContent = String(message.value.length);
    };

    updateCounter();
    message.addEventListener('input', updateCounter);
}

function initContactAjaxSubmit() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) {
        return;
    }

    const alertBox = document.getElementById('formAlert');
    const submitBtn = contactForm.querySelector('.submit-btn');
    const spinner = submitBtn ? submitBtn.querySelector('.spinner-border') : null;
    const label = submitBtn ? submitBtn.querySelector('.btn-label') : null;
    const originalLabel = label ? label.textContent : 'Send';

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (alertBox) {
            alertBox.className = 'alert d-none';
            alertBox.textContent = '';
        }

        if (submitBtn) {
            submitBtn.disabled = true;
        }
        if (spinner) {
            spinner.classList.remove('d-none');
        }
        if (label) {
            label.textContent = 'Sending...';
        }

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(contactForm),
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Unable to send message right now.');
            }

            if (alertBox) {
                alertBox.className = 'alert alert-success';
                alertBox.textContent = data.message || 'Message sent successfully.';
            }
            contactForm.reset();
            const counter = document.getElementById('messageCount');
            if (counter) {
                counter.textContent = '0';
            }
        } catch (error) {
            if (alertBox) {
                alertBox.className = 'alert alert-danger';
                alertBox.textContent = error.message || 'An unexpected error occurred.';
            }
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            if (spinner) {
                spinner.classList.add('d-none');
            }
            if (label) {
                label.textContent = originalLabel;
            }
        }
    });
}
