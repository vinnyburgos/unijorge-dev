// popup-exit.js — Popup de saída controlado por intervalo de tempo
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('exit-popup');
    if (!overlay) {
        console.warn('Popup de saída não encontrado (#exit-popup).');
        return;
    }

    const STORAGE_KEY = 'uj_exit_popup_decimo_2026_v1';
    const EXPIRATION_MINUTES = 10;
    let hasShownThisPage = false;

    const closeBtn = overlay.querySelector('.uvapop__close');
    const couponBtn = overlay.querySelector('#uj-coupon');
    const couponCode = couponBtn ? (couponBtn.getAttribute('data-coupon') || '').trim() : '';

    function canShowPopup() {
        const lastShown = localStorage.getItem(STORAGE_KEY);
        if (!lastShown) return true;
        const diffMinutes = (Date.now() - parseInt(lastShown, 10)) / 60000;
        return diffMinutes >= EXPIRATION_MINUTES;
    }

    function openPopup() {
        if (hasShownThisPage) return;
        if (!canShowPopup()) return;

        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        localStorage.setItem(STORAGE_KEY, Date.now().toString());
        hasShownThisPage = true;

        document.removeEventListener('mouseout', exitIntentHandler);
        console.log('[Popup Saída] Exibido.');
    }

    function closePopup() {
        overlay.classList.remove('is-visible');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        console.log('[Popup Saída] Fechado.');
    }

    function exitIntentHandler(e) {
        const leavingTop = (e.clientY <= 0) || (!e.relatedTarget && e.clientY < 10);
        if (leavingTop) openPopup();
    }

    document.addEventListener('mouseout', exitIntentHandler);

    function copyCoupon() {
        if (!couponCode || !couponBtn) return;

        function markCopied() {
            couponBtn.classList.add('is-copied');
            window.setTimeout(function() {
                couponBtn.classList.remove('is-copied');
            }, 1800);
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(couponCode).then(markCopied).catch(function() {
                fallbackCopy();
            });
            return;
        }

        fallbackCopy();

        function fallbackCopy() {
            var field = document.createElement('textarea');
            field.value = couponCode;
            field.setAttribute('readonly', '');
            field.style.position = 'fixed';
            field.style.left = '-9999px';
            document.body.appendChild(field);
            field.select();
            try {
                if (document.execCommand('copy')) markCopied();
            } catch (error) {
                console.warn('Não foi possível copiar o cupom.');
            }
            field.remove();
        }
    }

    if (closeBtn) closeBtn.addEventListener('click', closePopup);
    if (couponBtn) couponBtn.addEventListener('click', copyCoupon);
    overlay.addEventListener('click', function(ev) {
        if (ev.target === overlay) closePopup();
    });
    document.addEventListener('keydown', function(ev) {
        if (ev.key === 'Escape' && overlay.classList.contains('is-visible')) closePopup();
    });

    window.openExitPopup = openPopup;
    console.log('[Popup Saída] Script ativo. Intervalo mínimo:', EXPIRATION_MINUTES, 'minutos');
});
