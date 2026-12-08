import './bootstrap';
import { initializeContactForm } from '../../src/main.js';
import { initializeReservationChatbot } from './reservation-chatbot';

const menuButton = document.querySelector('.nav-toggle');
const navigation = document.querySelector('.primary-nav');

menuButton?.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    menuButton.setAttribute('aria-label', expanded ? 'Open navigation' : 'Close navigation');
    navigation?.classList.toggle('is-open', !expanded);
});

initializeContactForm();
initializeReservationChatbot();
