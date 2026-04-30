(function () {
    'use strict';

    function initSlider(root) {
        var viewport = root.querySelector('.ch-ft-sponsors-viewport');
        var track = root.querySelector('.ch-ft-sponsors-track');
        var prevBtn = root.querySelector('[data-ch-sponsors-prev]');
        var nextBtn = root.querySelector('[data-ch-sponsors-next]');
        if (!viewport || !track) return;

        var slides = Array.prototype.slice.call(track.children);
        if (slides.length === 0) return;

        var interval = parseInt(root.getAttribute('data-interval'), 10) || 3000;
        var index = 0;
        var timer = null;

        function step() {
            var slide = slides[0];
            if (!slide) return 0;
            var gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || 0) || 0;
            return slide.offsetWidth + gap;
        }

        function visibleCount() {
            var s = step();
            if (s <= 0) return 1;
            return Math.max(1, Math.floor(viewport.clientWidth / s));
        }

        function maxIndex() {
            return Math.max(0, slides.length - visibleCount());
        }

        function update() {
            track.style.transform = 'translateX(' + (-index * step()) + 'px)';
        }

        function next() {
            index = index >= maxIndex() ? 0 : index + 1;
            update();
        }

        function prev() {
            index = index <= 0 ? maxIndex() : index - 1;
            update();
        }

        function start() {
            stop();
            if (slides.length <= visibleCount()) return;
            timer = setInterval(next, interval);
        }

        function stop() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        if (nextBtn) nextBtn.addEventListener('click', function () { next(); start(); });
        if (prevBtn) prevBtn.addEventListener('click', function () { prev(); start(); });

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', start);

        window.addEventListener('resize', function () {
            if (index > maxIndex()) index = 0;
            update();
        });

        update();
        start();
    }

    function init() {
        var roots = document.querySelectorAll('[data-ch-sponsors-slider]');
        Array.prototype.forEach.call(roots, initSlider);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
