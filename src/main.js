export function initializeContactForm() {
    const form = document.querySelector('[data-contact-form]');
    const feedback = form?.querySelector('[data-contact-feedback]');

    if (!form || !feedback) {
        return;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submitButton = form.querySelector('button[type="submit"]');
        const originalButtonText = submitButton?.textContent ?? '';
        const formData = new FormData(form);
        const csrfToken = formData.get('_token');
        const payload = Object.fromEntries(formData.entries());
        delete payload._token;

        feedback.hidden = false;
        feedback.className = 'form-success';
        feedback.textContent = 'Sending your message…';
        form.setAttribute('aria-busy', 'true');

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Sending…';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': String(csrfToken ?? ''),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            });

            let result;
            try {
                result = await response.json();
            } catch {
                throw new Error('The server returned an unreadable response. Please try again.');
            }

            if (!response.ok) {
                const validationMessages = Object.values(result.errors ?? {}).flat();
                throw new Error(
                    validationMessages.length
                        ? validationMessages.join(' ')
                        : (result.message ?? 'Your message could not be sent. Please try again.')
                );
            }

            feedback.textContent = [
                result.message,
                result.mail_status,
                result.mail_warning,
            ].filter(Boolean).join(' ');
            form.reset();
        } catch (error) {
            feedback.className = 'form-warning';
            feedback.textContent = error instanceof Error
                ? error.message
                : 'Your message could not be sent. Please try again.';
        } finally {
            form.removeAttribute('aria-busy');
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        }
    });
}
