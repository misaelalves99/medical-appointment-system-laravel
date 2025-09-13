// resources/js/app.js

import './bootstrap';
import './components/navbar.js';

const toggleButton = document.getElementById('navbarToggle');
const navbarLinks = document.getElementById('navbarLinks');

if (toggleButton && navbarLinks) {
    toggleButton.addEventListener('click', () => {
        navbarLinks.classList.toggle('active');
    });
}
