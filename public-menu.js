(() => {
    const toggle = document.querySelector('.public-menu-toggle');
    const menu = document.getElementById('public-menu');
    const year = document.getElementById('year');

    if (year) {
        year.textContent = String(new Date().getFullYear());
    }

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') !== 'true';
        toggle.setAttribute('aria-expanded', String(isOpen));
        menu.classList.toggle('open', isOpen);
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', 'false');
            menu.classList.remove('open');
        });
    });
})();
