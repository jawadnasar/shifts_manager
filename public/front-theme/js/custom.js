(function () {
    var header = document.getElementById('siteHeader');
    var toggle = document.querySelector('.nav-toggle');
    var body = document.body;

    function onScroll() {
        if (!header) return;
        header.classList.toggle('is-stuck', window.scrollY > 8);
    }

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    if (toggle) {
        toggle.addEventListener('click', function () {
            var open = body.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        });
    }

    document.querySelectorAll('.nav-drop__toggle').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            var item = button.closest('.nav-drop');
            var open = item.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    document.querySelectorAll('.nav-panel a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 1180) {
                body.classList.remove('nav-open');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduce && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.16 });

        document.querySelectorAll('.reveal-on-scroll').forEach(function (el) {
            observer.observe(el);
        });
    } else {
        document.querySelectorAll('.reveal-on-scroll').forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (reduce || !target) {
            el.textContent = target + (el.getAttribute('data-suffix') || '');
            return;
        }
        var start = 0;
        var step = Math.max(1, Math.round(target / 40));
        var timer = setInterval(function () {
            start += step;
            if (start >= target) {
                start = target;
                clearInterval(timer);
            }
            el.textContent = start + (el.getAttribute('data-suffix') || '');
        }, 28);
    });
})();
