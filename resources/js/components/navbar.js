document.addEventListener('DOMContentLoaded', () => {
    const toggleButton = document.getElementById('navbarToggle');
    const navbarLinks = document.getElementById('navbarLinks');

    if (toggleButton && navbarLinks) {
        toggleButton.addEventListener('click', () => {
            const expanded = toggleButton.getAttribute('aria-expanded') === 'true' || false;
            toggleButton.setAttribute('aria-expanded', !expanded);
            toggleButton.setAttribute('aria-label', !expanded ? 'Fechar menu' : 'Abrir menu');
            navbarLinks.classList.toggle('active');
        });
    }
});
