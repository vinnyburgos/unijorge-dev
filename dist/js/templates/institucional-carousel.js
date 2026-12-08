(() => {
    'use strict';

    const carousels = document.querySelectorAll('[data-institutional-carousel]');

    carousels.forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const prev = carousel.querySelector('[data-carousel-prev]');
        const next = carousel.querySelector('[data-carousel-next]');
        const status = carousel.querySelector('[data-carousel-status]');

        if (!track || slides.length < 2 || !prev || !next) return;

        let current = 0;
        let timer = null;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const show = (index) => {
            current = (index + slides.length) % slides.length;
            track.style.transform = `translate3d(-${current * 100}%, 0, 0)`;

            slides.forEach((slide, slideIndex) => {
                const active = slideIndex === current;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });

            dots.forEach((dot, dotIndex) => {
                const active = dotIndex === current;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });

            if (status) status.textContent = `Banner ${current + 1} de ${slides.length}`;
        };

        const stop = () => {
            if (timer) window.clearInterval(timer);
            timer = null;
        };

        const start = () => {
            stop();
            if (!reducedMotion && !document.hidden) {
                timer = window.setInterval(() => show(current + 1), 7000);
            }
        };

        prev.addEventListener('click', () => { show(current - 1); start(); });
        next.addEventListener('click', () => { show(current + 1); start(); });
        dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.carouselDot)); start(); }));

        carousel.addEventListener('mouseenter', stop);
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', stop);
        carousel.addEventListener('focusout', start);
        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') show(current - 1);
            if (event.key === 'ArrowRight') show(current + 1);
        });
        document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());

        show(0);
        start();
    });
})();
