(function () {
    var header = document.getElementById('siteHeader');
    var toggle = document.querySelector('.nav-toggle');
    var body = document.body;
    var root = document.documentElement;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

    function setCount(el, value) {
        el.textContent = value + (el.getAttribute('data-suffix') || '');
    }

    function animateCount(el) {
        if (el.getAttribute('data-counted') === 'true') return;
        el.setAttribute('data-counted', 'true');
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (!target) {
            setCount(el, target || 0);
            return;
        }
        if (reduce) {
            setCount(el, target);
            return;
        }
        var start = 0;
        var step = Math.max(1, Math.round(target / 36));
        var timer = setInterval(function () {
            start += step;
            if (start >= target) {
                start = target;
                clearInterval(timer);
            }
            setCount(el, start);
        }, 28);
    }

    function fillBars(scope) {
        (scope || document).querySelectorAll('.progress-bar[data-percent]').forEach(function (bar) {
            var pct = bar.getAttribute('data-percent') || '0';
            bar.style.width = pct + '%';
        });
    }

    if (reduce || !('IntersectionObserver' in window)) {
        root.classList.remove('motion-on');
        document.querySelectorAll('.reveal-on-scroll, .motion-item').forEach(function (el) {
            el.classList.add('is-visible');
        });
        document.querySelectorAll('[data-count]').forEach(function (el) {
            animateCount(el);
        });
        fillBars(document);
        return;
    }

    try {
    root.classList.add('motion-on');

    var selector = [
        '.reveal-on-scroll',
        '.section-head',
        '.feature-card',
        '.service-card',
        '.step-card',
        '.stat',
        '.service-row',
        '.about-feature',
        '.cta-band',
        '.contact-card',
        '.contact-panel',
        '.article-wrap > .row',
        '.article-wrap > .reply_section',
        '.form-shell',
        '.blog-card',
        '.sidebar-widget',
        '.split',
        '.logo-row',
        '.review-card',
        '.review-form',
        '#reviewsSidebar .card',
        '#reviewsMain > .heading_container',
        '.auth-aside',
        '.auth-card',
        '.site-footer .footer-grid > div',
        '.alert',
        '.thank-you-panel'
    ].join(',');

    var items = [];
    document.querySelectorAll(selector).forEach(function (el) {
        if (el.closest('.home-hero') || el.closest('.site-header') || el.closest('.nav-panel')) return;
        if (el.classList.contains('reveal')) return;
        el.classList.add('motion-item');
        items.push(el);
    });

    items.forEach(function (el) {
        var parent = el.parentElement;
        if (!parent) return;
        var siblings = Array.prototype.filter.call(parent.children, function (child) {
            return child.classList && child.classList.contains('motion-item');
        });
        var index = siblings.indexOf(el);
        if (index > 0) {
            el.style.setProperty('--motion-delay', Math.min(index, 5) * 0.07 + 's');
        }
        if (el.classList.contains('service-row')) {
            el.classList.add(index % 2 === 0 ? 'motion-left' : 'motion-right');
        } else if (el.classList.contains('feature-card') || el.classList.contains('service-card') || el.classList.contains('stat')) {
            el.classList.add('motion-scale');
        }
    });

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            el.classList.add('is-visible');
            el.querySelectorAll('[data-count]').forEach(animateCount);
            if (el.hasAttribute('data-count')) animateCount(el);
            fillBars(el);
            observer.unobserve(el);
        });
    }, { threshold: 0.14, rootMargin: '0px 0px -6% 0px' });

    items.forEach(function (el) {
        observer.observe(el);
    });

    document.querySelectorAll('[data-count]').forEach(function (el) {
        if (!el.closest('.motion-item')) animateCount(el);
    });

    window.setTimeout(function () {
        document.querySelectorAll('.motion-item:not(.is-visible)').forEach(function (el) {
            var rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                el.classList.add('is-visible');
            }
        });
    }, 1200);
    } catch (error) {
        root.classList.remove('motion-on');
        document.querySelectorAll('.reveal-on-scroll, .motion-item').forEach(function (el) {
            el.classList.add('is-visible');
        });
    }
})();
