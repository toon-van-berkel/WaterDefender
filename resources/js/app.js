import './components/navbar.js';
import './components/playground/main.js';
import './components/wave-link.js';
import './components/sidebar.js';
import './components/success-overlay.js';
import './components/multi-step.js';
import './components/stripe-checkout.js';
import './components/admin-charts.js';
import './transitions/auth-navigation.js';

import './echo.js';

import { updateSidebarHeight } from './components/sidebar';

const sidebar = document.querySelector('.sidebar');
const header = document.querySelector('.site-header');
const footer = document.querySelector('.footer');

let frame = null;

const update = () => {
    if (frame !== null) return;

    frame = requestAnimationFrame(() => {
        frame = null;

        updateSidebarHeight(sidebar, header, footer);
    });
};

window.addEventListener('scroll', update, { passive: true });
window.addEventListener('resize', update, { passive: true });

update();

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */
