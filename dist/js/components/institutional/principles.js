(() => {
    const groups = document.querySelectorAll('[data-institutional-principles]');
    const mobileQuery = window.matchMedia('(max-width: 899px)');

    const syncGroup = (group) => {
        const triggers = group.querySelectorAll('[data-principles-trigger]');

        triggers.forEach((trigger) => {
            const panelId = trigger.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            if (!panel) return;

            if (mobileQuery.matches) {
                trigger.setAttribute('aria-expanded', 'false');
                panel.hidden = true;
            } else {
                trigger.setAttribute('aria-expanded', 'true');
                panel.hidden = false;
            }
        });
    };

    groups.forEach((group) => {
        syncGroup(group);

        group.addEventListener('click', (event) => {
            if (!mobileQuery.matches) return;

            const trigger = event.target.closest('[data-principles-trigger]');
            if (!trigger || !group.contains(trigger)) return;

            const panelId = trigger.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            if (!panel) return;

            const expanded = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            panel.hidden = expanded;
        });
    });

    const syncAll = () => groups.forEach(syncGroup);

    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', syncAll);
    } else if (typeof mobileQuery.addListener === 'function') {
        mobileQuery.addListener(syncAll);
    }
})();
