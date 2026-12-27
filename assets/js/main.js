/* ==========================================================================
   main.js: plain JavaScript, no jQuery
   1. Scroll animations (AOS)  2. Header and menu  3. Count-up numbers
   4. Industries fan  5. Client videos  6. Form checks  7. Flight path
   ========================================================================== */
(function () {
    'use strict';

    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Scroll animations */
    if (window.AOS) {
        AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 80, disable: calm });
    }

    /* 2. Header and menu */
    const header = $('.site-header');
    const setSticky = () => header.classList.toggle('sticky', scrollY > 160);
    addEventListener('scroll', setSticky, { passive: true });
    setSticky();

    const toggle = $('.menu-toggle');
    const nav = $('.main-nav');
    const setMenu = open => {
        toggle.setAttribute('aria-expanded', open);
        nav.classList.toggle('open', open);
    };
    toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
    $$('.sub-toggle').forEach(b => b.addEventListener('click', () =>
        b.setAttribute('aria-expanded', b.getAttribute('aria-expanded') !== 'true')));
    document.addEventListener('keydown', ev => {
        if (ev.key !== 'Escape') return;
        const sub = $('.sub-toggle[aria-expanded="true"]');
        if (sub) {
            sub.setAttribute('aria-expanded', false);
            sub.focus();
        } else if (nav.classList.contains('open')) {
            setMenu(false);
            toggle.focus();
        }
    });
    document.addEventListener('click', ev => {
        if (!header.contains(ev.target)) {
            setMenu(false);
            $$('.sub-toggle').forEach(b => b.setAttribute('aria-expanded', false));
        }
    });

    /* Runs a function once, when an element comes into view */
    const onView = (el, fn, threshold = .4) => {
        if (!('IntersectionObserver' in window)) return fn();
        const io = new IntersectionObserver(items => {
            if (items.some(i => i.isIntersecting)) { io.disconnect(); fn(); }
        }, { threshold });
        io.observe(el);
    };

    /* 3. Count-up numbers. The real number is already in the HTML. */
    if (!calm) {
        $$('.count-up').forEach(el => onView(el, () => {
            const end = +el.dataset.count, text = el.textContent, start = performance.now();
            const step = now => {
                const t = Math.min((now - start) / 1300, 1);
                el.textContent = t < 1 ? Math.round(end * (1 - (1 - t) ** 4)).toLocaleString('en-US') + '+' : text;
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }));
    }

    /* 4. Industries fan opens when it comes into view */
    const fan = $('.fan');
    if (fan) calm ? fan.classList.add('is-open') : onView(fan, () => fan.classList.add('is-open'), .25);

    /* 5. Client videos open in a player on the page */
    const dialog = $('#videoDialog');
    if (dialog && dialog.showModal) {
        const box = $('.video-box', dialog);
        $$('[data-video]').forEach(a => a.addEventListener('click', ev => {
            if (ev.ctrlKey || ev.metaKey || ev.shiftKey) return;
            ev.preventDefault();
            const frame = document.createElement('iframe');
            frame.src = 'https://www.youtube-nocookie.com/embed/' + a.dataset.video + '?autoplay=1&rel=0';
            frame.title = 'Video: ' + a.dataset.title;
            frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            frame.referrerPolicy = 'strict-origin-when-cross-origin';
            box.replaceChildren(frame);
            dialog.showModal();
        }));
        $('.dialog-close', dialog).addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', ev => { if (ev.target === dialog) dialog.close(); });
        dialog.addEventListener('close', () => box.replaceChildren());
    }

    /* 6. Form checks. Same rules and messages as the live contact form. */
    const form = $('#contact_form');
    if (form) {
        const rules = {
            msagers: [[/\S/, 'Please enter your message.'], [/^[\s\S]{5,}$/, 'Message must be at least 5 characters.'], [/^(?![\s\S]*(?:https?:\/\/|www\.))/, 'Message should not contain URLs.']],
            wenmers: [[/\S/, 'Please enter your name.'], [/^.{2,}$/, 'Name must be at least 2 characters.'], [/^[A-Za-z\s.'-]+$/, 'Please enter a valid name.']],
            phne: [[/\S/, 'Please enter your phone number.'], [/^[0-9\s+()-]{10,15}$/, 'Please enter a valid phone number (10-15 digits).']],
            eail: [[/\S/, 'Please enter your email address.'], [/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/, 'Please enter a valid email address.']],
            svweb: [[/\S/, 'Please enter your website URL.'], [/^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(\/\S*)?$/, 'Please enter a valid website (e.g., example.com or https://www.example.com).']]
        };
        const check = name => {
            const input = form.elements[name], value = input.value.trim();
            const failed = rules[name].find(([test]) => !test.test(value));
            let note = $('#' + name + '-error');
            if (!failed) {
                if (note) note.remove();
                input.removeAttribute('aria-invalid');
                input.removeAttribute('aria-describedby');
                return true;
            }
            if (!note) {
                note = document.createElement('span');
                note.className = 'text-danger';
                note.id = name + '-error';
                input.after(note);
            }
            note.textContent = failed[1];
            input.setAttribute('aria-invalid', 'true');
            input.setAttribute('aria-describedby', note.id);
            return false;
        };
        form.noValidate = true;
        Object.keys(rules).forEach(name => {
            const input = form.elements[name];
            input.addEventListener('change', () => check(name));
            input.addEventListener('input', () => { if (input.hasAttribute('aria-invalid')) check(name); });
        });
        form.addEventListener('submit', ev => {
            const bad = Object.keys(rules).filter(name => !check(name));
            if (bad.length) {
                ev.preventDefault();
                form.elements[bad[0]].focus();
            }
        });
    }

    /* 7. Dotted flight path between the sections, with a butterfly that follows the scroll.
          Decoration only: wide screens, home page. */
    const main = $('.page-home main');
    const wide = matchMedia('(min-width: 1200px)');
    if (main) {
        const NS = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(NS, 'svg');
        const path = document.createElementNS(NS, 'path');
        svg.setAttribute('class', 'flight');
        svg.setAttribute('aria-hidden', 'true');
        for (const [k, v] of Object.entries({ fill: 'none', stroke: '#e83c3c', 'stroke-opacity': '.5', 'stroke-width': '3', 'stroke-linecap': 'round', 'stroke-dasharray': '1 12' })) path.setAttribute(k, v);
        svg.append(path);
        main.prepend(svg);
        const bug = new Image();
        bug.src = 'assets/images/home/xcodefix-butterfly.webp';
        bug.alt = '';
        bug.className = 'flight-butterfly';
        main.append(bug);

        let table = [], at = 0, running = false, height = 0;

        const draw = () => {
            if (!wide.matches) return;
            const w = main.clientWidth, rem = parseFloat(getComputedStyle(document.documentElement).fontSize);
            const edge = Math.max(1.6 * rem, w / 2 - 43.4 * rem), L = edge, R = w - edge, W = R - L, r = 6 * rem;
            const parts = $$('main > section').slice(1).map(s => ({ end: s.offsetTop + s.offsetHeight, rise: s.classList.contains('stats') }));
            const top = main.children[1].offsetTop + main.children[1].offsetHeight;
            const d = [];
            const add = (cmd, ...n) => d.push(cmd + n.map(Math.round).join(' '));
            add('M', w / 2, top - rem);
            add('C', w * .36, top - rem, L + W * .16, top - .5 * rem, L + r, top + 1.4 * rem);
            add('Q', L, top + 3.5 * rem, L, top + 3.5 * rem + r);
            let left = true;
            parts.forEach(s => {
                const x = left ? L : R, to = left ? R : L, dir = left ? 1 : -1, y = s.end;
                if (s.rise) {   // under the four numbers, rising to the right
                    add('L', x, y - 2 * rem - r);
                    add('Q', x, y - 2 * rem, x + r, y - 1.6 * rem);
                    add('C', L + W * .4, y, L + W * .5, y - 14 * rem, L + W * .78, y - 20.5 * rem);
                    add('C', R - r, y - 24 * rem, R, y - 25 * rem, R, y - 15 * rem);
                } else {
                    add('L', x, y - r);
                    add('Q', x, y, x + dir * r, y);
                    add('C', x + dir * W * .35, y, to - dir * W * .35, y, to - dir * r, y);
                    add('Q', to, y, to, y + r);
                }
                left = !left;
            });
            // last turn, down into the footer
            const end = parts[parts.length - 1].end, x = left ? L : R;
            add('L', x, end + 22 * rem);
            add('Q', x, end + 28 * rem, x + (left ? 4 : -4) * rem, end + 31 * rem);
            height = main.offsetHeight;
            svg.setAttribute('width', w);
            svg.setAttribute('height', height);
            path.setAttribute('d', d.join(''));
            const total = path.getTotalLength(), n = 700;
            let low = 0;
            table = Array.from({ length: n + 1 }, (_, i) => {
                const q = path.getPointAtLength(total * i / n);
                low = Math.max(low, q.y);
                return { x: q.x, y: q.y, low };
            });
            place(true);
        };

        const target = () => {
            const y = scrollY - main.offsetTop + innerHeight * .55;
            const i = table.findIndex(t => t.low >= y);
            return i < 0 ? table.length - 1 : i;
        };
        const paint = () => {
            const i = Math.floor(at), a = table[i], b = table[Math.min(i + 1, table.length - 1)], f = at - i, size = bug.offsetWidth / 2;
            const lean = Math.max(-28, Math.min(28, (b.x - a.x) * 1.2));
            const x = Math.max(size + 6, Math.min(main.clientWidth - size - 6, a.x + (b.x - a.x) * f));   // keep the whole butterfly on screen
            bug.style.transform = `translate(${x - size}px, ${a.y + (b.y - a.y) * f - size}px) rotate(${lean}deg)`;
        };
        const place = now => {
            if (!table.length || !wide.matches) return;
            const to = target();
            if (now || calm) { at = to; return paint(); }
            if (running) return;
            running = true;
            const step = () => {
                const gap = target() - at;
                at += gap * .07;
                paint();
                if (Math.abs(gap) > .15) requestAnimationFrame(step); else running = false;
            };
            requestAnimationFrame(step);
        };

        addEventListener('scroll', () => place(), { passive: true });
        let timer;
        new ResizeObserver(() => { clearTimeout(timer); timer = setTimeout(draw, 120); }).observe(main);
    }
})();
