(function () {
    'use strict';

    let lastTrigger = null;

    document.addEventListener('click', function (event) {
        const openTrigger = event.target.closest(
            '[data-careers-modal-open]'
        );

        if (openTrigger) {
            const modalId = openTrigger.dataset.careersModalOpen;
            const modal = document.getElementById(modalId);

            if (!(modal instanceof HTMLDialogElement)) {
                return;
            }

            lastTrigger = openTrigger;

            if (!modal.open) {
                modal.showModal();
            }

            return;
        }

        const closeTrigger = event.target.closest(
            '[data-careers-modal-close]'
        );

        if (closeTrigger) {
            const modal = closeTrigger.closest('dialog');

            if (modal instanceof HTMLDialogElement) {
                modal.close();
            }
        }
    });

    document.addEventListener('click', function (event) {
        const modal = event.target;

        if (
            modal instanceof HTMLDialogElement &&
            modal.matches('.careers-modal')
        ) {
            modal.close();
        }
    });

    document.addEventListener('close', function (event) {
        if (!event.target.matches('.careers-modal')) {
            return;
        }

        lastTrigger?.focus();
        lastTrigger = null;
    }, true);
})();