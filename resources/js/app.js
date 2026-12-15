import './components/navbar.js';
import './components/playground/main.js';
import './components/wave-link.js';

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
