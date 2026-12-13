(function () {
    const root = document.documentElement;
    root.classList.add('js');

    // Theme toggle (remembers choice when storage is available)
    const toggle = document.getElementById('theme-toggle');
    if (toggle) {
        toggle.addEventListener('click', function () {
            const current = root.dataset.theme
                || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            const next = current === 'dark' ? 'light' : 'dark';
            root.dataset.theme = next;
            try { localStorage.setItem('theme', next); } catch (e) {}
        });
    }

    // Mobile menu
    const btn = document.getElementById('menu-btn');
    const links = document.getElementById('nav-links');
    if (btn && links) {
        btn.addEventListener('click', function () {
            const open = links.classList.toggle('open');
            btn.setAttribute('aria-expanded', String(open));
        });
        links.addEventListener('click', function (e) {
            if (e.target.closest('a')) { links.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }
        });
    }

    // Nav border on scroll
    const nav = document.querySelector('.nav');
    const onScroll = function () { nav && nav.classList.toggle('scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Reveal on scroll
    const items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    // Static-site contact form: submit to FormSubmit in the background.
    // Without JS the form still posts normally and FormSubmit redirects back.
    const form = document.getElementById('contact-form');
    if (form && form.dataset.ajax && window.fetch) {
        const ok = form.querySelector('[data-form-ok]');
        const err = form.querySelector('[data-form-err]');
        const submit = form.querySelector('[type=submit]');
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.reportValidity()) return;
            ok.hidden = true; err.hidden = true; submit.disabled = true;
            fetch(form.dataset.ajax, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            })
                .then(function (r) { return r.ok ? r.json() : Promise.reject(r); })
                .then(function (d) {
                    if (String(d.success) !== 'true') throw d;
                    form.reset(); ok.hidden = false;
                })
                .catch(function () { err.hidden = false; })
                .finally(function () { submit.disabled = false; });
        });
    }
})();
