const questions = [
    { key: 'customer_name', prompt: 'What name should we put on the trip request?', type: 'text', required: true, maxLength: 120, autocomplete: 'name' },
    { key: 'email', prompt: 'What email address can our travel team use to reach you?', type: 'email', required: true, maxLength: 255, autocomplete: 'email' },
    { key: 'phone', prompt: 'Would you like to share a phone number? It’s optional.', type: 'tel', required: false, maxLength: 40, autocomplete: 'tel' },
    { key: 'guests', prompt: 'How many guests are travelling? Choose 1 to 12.', type: 'number', required: true, min: 1, max: 12, value: '1' },
    { key: 'preferred_departure_date', prompt: 'Do you have a preferred departure date? It’s optional.', type: 'date', required: false, min: getTomorrowDate() },
    { key: 'note', prompt: 'Anything else our travel team should know? This is optional.', type: 'text', required: false, maxLength: 3000 },
];

function getTomorrowDate() {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const year = tomorrow.getFullYear();
    const month = String(tomorrow.getMonth() + 1).padStart(2, '0');
    const day = String(tomorrow.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

function appendMessage(container, text, sender) {
    const message = document.createElement('p');
    message.className = `chat-message chat-message-${sender}`;
    message.textContent = text;
    container.append(message);
    container.scrollTop = container.scrollHeight;
}

function setupReservationChatbot(root) {
    const launcher = root.querySelector('[data-chat-launcher]');
    const panel = root.querySelector('[data-chat-panel]');
    const closeButton = root.querySelector('[data-chat-close]');
    const messages = root.querySelector('[data-chat-messages]');
    const form = root.querySelector('[data-chat-form]');
    const label = root.querySelector('[data-chat-label]');
    const input = root.querySelector('[data-chat-input]');
    const skipButton = root.querySelector('[data-chat-skip]');
    const actions = root.querySelector('[data-chat-actions]');
    const endpoint = root.dataset.endpoint;
    const csrfToken = root.dataset.csrfToken;
    const tourTitle = root.dataset.tourTitle;

    if (!launcher || !panel || !closeButton || !messages || !form || !label || !input || !skipButton || !actions || !endpoint || !csrfToken) {
        return;
    }

    const answers = {};
    let questionIndex = 0;
    let started = false;
    let submitted = false;

    const togglePanel = (open) => {
        panel.hidden = !open;
        launcher.setAttribute('aria-expanded', String(open));
        if (open && !started) {
            started = true;
            appendMessage(messages, `Hi! I can help send a trip request for ${tourTitle}. It won’t confirm a booking or take payment.`, 'bot');
            askQuestion();
        }
        if (open) {
            input.focus();
        } else {
            launcher.focus();
        }
    };

    function askQuestion() {
        if (questionIndex >= questions.length) {
            showSummary();
            return;
        }

        const question = questions[questionIndex];
        appendMessage(messages, question.prompt, 'bot');
        label.textContent = question.prompt;
        input.type = question.type;
        input.required = question.required;
        input.maxLength = question.maxLength ?? 120;
        input.min = question.min ?? '';
        input.max = question.max ?? '';
        input.minLength = question.type === 'text' && question.required ? 2 : 0;
        input.autocomplete = question.autocomplete ?? 'off';
        input.value = question.value ?? '';
        input.placeholder = question.type === 'number' ? '1–12' : '';
        skipButton.hidden = question.required;
        form.hidden = false;
        actions.hidden = true;
        actions.replaceChildren();
        input.focus();
    }

    const advance = (rawValue, skipped = false) => {
        const question = questions[questionIndex];
        const value = skipped ? '' : rawValue.trim();

        if (!skipped && question.required && value === '') {
            input.reportValidity();
            return;
        }

        if (!skipped && question.key === 'guests') {
            const guests = Number(value);
            if (!Number.isInteger(guests) || guests < 1 || guests > 12) {
                input.setCustomValidity('Please enter a whole number between 1 and 12.');
                input.reportValidity();
                input.setCustomValidity('');
                return;
            }
        }

        if (!skipped && question.key === 'email' && !input.checkValidity()) {
            input.reportValidity();
            return;
        }

        answers[question.key] = value;
        appendMessage(messages, skipped || value === '' ? 'Skip this question' : value, 'visitor');
        questionIndex += 1;
        askQuestion();
    };

    function showSummary() {
        const summary = [
            `Trip: ${tourTitle}`,
            `Name: ${answers.customer_name}`,
            `Email: ${answers.email}`,
            `Phone: ${answers.phone || 'Not provided'}`,
            `Guests: ${answers.guests}`,
            `Preferred date: ${answers.preferred_departure_date || 'Flexible'}`,
            `Note: ${answers.note || 'None'}`,
        ].join('\n');

        appendMessage(messages, `Please review your request:\n${summary}\n\nSend this as a pending request?`, 'bot');
        form.hidden = true;
        actions.replaceChildren();
        actions.hidden = false;

        const confirmButton = document.createElement('button');
        confirmButton.className = 'chat-send';
        confirmButton.type = 'button';
        confirmButton.textContent = 'Send trip request';
        confirmButton.addEventListener('click', () => submitRequest(confirmButton));

        const restartButton = document.createElement('button');
        restartButton.className = 'chat-skip';
        restartButton.type = 'button';
        restartButton.textContent = 'Start over';
        restartButton.addEventListener('click', restart);

        actions.append(confirmButton, restartButton);
    }

    async function submitRequest(confirmButton) {
        if (submitted) {
            return;
        }

        confirmButton.disabled = true;
        confirmButton.textContent = 'Sending…';

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(answers),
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
                        : (result.message ?? 'Your request could not be sent. Please try again.')
                );
            }

            submitted = true;
            appendMessage(messages, result.message, 'bot');
            if (result.mail_warning) {
                appendMessage(messages, result.mail_warning, 'bot');
            } else if (result.mail_status) {
                appendMessage(messages, result.mail_status, 'bot');
            }
            actions.replaceChildren();

            const restartButton = document.createElement('button');
            restartButton.className = 'chat-skip';
            restartButton.type = 'button';
            restartButton.textContent = 'Start another request';
            restartButton.addEventListener('click', restart);
            actions.append(restartButton);
            actions.hidden = false;
        } catch (error) {
            appendMessage(
                messages,
                error instanceof Error ? error.message : 'Your request could not be sent. Please try again.',
                'bot'
            );
            confirmButton.disabled = false;
            confirmButton.textContent = 'Try sending again';
        }
    }

    function restart() {
        Object.keys(answers).forEach((key) => delete answers[key]);
        questionIndex = 0;
        started = true;
        submitted = false;
        messages.replaceChildren();
        appendMessage(messages, `Let’s start a new trip request for ${tourTitle}.`, 'bot');
        askQuestion();
    }

    launcher.addEventListener('click', () => togglePanel(panel.hidden));
    closeButton.addEventListener('click', () => togglePanel(false));
    skipButton.addEventListener('click', () => advance('', true));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        advance(input.value);
    });
}

export function initializeReservationChatbot() {
    document.querySelectorAll('[data-reservation-chatbot]').forEach(setupReservationChatbot);
}
