(() => {
    const accordions = document.querySelectorAll('[data-institutional-accordion]');

    accordions.forEach((accordion) => {
        accordion.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-accordion-trigger]');
            if (!trigger || !accordion.contains(trigger)) return;

            const panelId = trigger.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            if (!panel) return;

            const expanded = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            panel.hidden = expanded;
        });
    });
})();
