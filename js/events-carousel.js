(function () {
    'use strict';
    document.querySelectorAll('.events-carousel').forEach(function (section) {
        var track = section.querySelector('.events-track');
        var controls = section.querySelector('.events-controls');
        var previous = section.querySelector('.events-prev');
        var next = section.querySelector('.events-next');
        var cards = Array.from(track.children);
        var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        function updateControls() {
            var end = track.scrollWidth - track.clientWidth;
            controls.hidden = end <= 2;
            previous.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= end - 2;
            previous.classList.toggle('disabled', previous.disabled);
            next.classList.toggle('disabled', next.disabled);
        }

        function move(direction) {
            var positions = cards.map(function (card) { return card.offsetLeft; });
            var current = track.scrollLeft;
            var target;
            if (direction > 0) {
                target = positions.find(function (left) { return left > current + 2; });
                if (target === undefined) target = track.scrollWidth - track.clientWidth;
            } else {
                target = positions.reverse().find(function (left) { return left < current - 2; });
                if (target === undefined) target = 0;
            }
            track.scrollTo({ left: target, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
        }

        previous.addEventListener('click', function () { move(-1); });
        next.addEventListener('click', function () { move(1); });
        track.addEventListener('keydown', function (event) {
            if (event.target !== track) return;
            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                move(event.key === 'ArrowRight' ? 1 : -1);
            } else if (event.key === 'Home' || event.key === 'End') {
                event.preventDefault();
                track.scrollTo({ left: event.key === 'Home' ? 0 : track.scrollWidth, behavior: 'auto' });
            }
        });
        track.addEventListener('scroll', updateControls, { passive: true });
        if ('ResizeObserver' in window) new ResizeObserver(updateControls).observe(track);
        window.addEventListener('resize', updateControls);
        updateControls();
    });
}());
