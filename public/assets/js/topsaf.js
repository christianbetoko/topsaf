/* TOP SANTÉ FUKANG : menu, diaporama, photos agrandies, partage, recherche d'adresses. */
(() => {
    const $$ = (s, root = document) => [...root.querySelectorAll(s)];

    const english = document.documentElement.lang === 'en';
    const say = (fr, en) => english ? en : fr;

    // Mode sombre, gardé en mémoire dans le navigateur
    const theme = document.querySelector('[data-theme-toggle]');
    const root = document.documentElement;
    const syncTheme = () => theme?.setAttribute('aria-pressed', root.dataset.theme === 'dark');
    theme?.addEventListener('click', () => {
        const set = () => {
            root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('topsaf-theme', root.dataset.theme); } catch { /* navigation privée */ }
            syncTheme();
        };
        // Le nouveau thème s'ouvre en cercle depuis le bouton
        if (!document.startViewTransition || matchMedia('(prefers-reduced-motion: reduce)').matches) return set();
        const { left, top, width, height } = theme.getBoundingClientRect();
        root.style.setProperty('--x', `${left + width / 2}px`);
        root.style.setProperty('--y', `${top + height / 2}px`);
        document.startViewTransition(set);
    });
    syncTheme();

    // Menu
    const nav = document.querySelector('.nav');
    const burger = document.querySelector('.burger');
    const closeSubs = (except) => $$('.nav-toggle').forEach((b) => b !== except && b.setAttribute('aria-expanded', 'false'));
    const setNav = (open) => {
        nav.style.setProperty('--from', `${document.querySelector('.top').getBoundingClientRect().bottom}px`);
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('is-locked', open);
        burger.setAttribute('aria-expanded', open);
        burger.querySelector('span').textContent = open ? say('Fermer', 'Close') : 'Menu';
    };
    burger?.addEventListener('click', () => setNav(!nav.classList.contains('is-open')));
    $$('.nav-toggle').forEach((b) => b.addEventListener('click', () => {
        closeSubs(b);
        b.setAttribute('aria-expanded', b.getAttribute('aria-expanded') !== 'true');
    }));
    document.addEventListener('click', (e) => { if (!e.target.closest('.nav li')) closeSubs(); });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        closeSubs();
        if (nav?.classList.contains('is-open')) { setNav(false); burger.focus(); }
    });
    matchMedia('(min-width: 1041px)').addEventListener('change', (e) => e.matches && setNav(false));

    // Grand slider de l'accueil. La barre de progression sert de minuterie : sans animation, il n'avance pas seul.
    const slider = document.querySelector('[data-slider]');
    const bars = slider ? $$('.slider-bars button', slider) : [];
    if (bars.length > 1) {
        const slides = $$('.slide', slider), pause = slider.querySelector('[data-pause]');
        let at = 0, startX = null;
        const show = (i) => {
            const next = (i + slides.length) % slides.length;
            if (next === at) return;
            slides.forEach((el, n) => {
                el.classList.toggle('was-on', n === at);
                el.classList.toggle('is-on', n === next);
                el.classList.toggle('is-next', n === next);
                el.inert = n !== next;
            });
            // La photo suivante est chargée d'avance
            slides[(next + 1) % slides.length].querySelector('img').loading = 'eager';
            at = next;
            bars.forEach((bar, n) => bar.setAttribute('aria-current', n === at));
        };
        const setPause = (on) => {
            slider.classList.toggle('is-paused', on);
            pause.setAttribute('aria-pressed', on);
            pause.setAttribute('aria-label', on ? say('Reprendre', 'Play') : say('Mettre en pause', 'Pause'));
            pause.firstElementChild.className = on ? 'fa fa-play' : 'fa fa-pause';
        };
        const hold = (on) => slider.classList.toggle('is-held', on);
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) pause.hidden = true;
        else slider.classList.add('is-auto');
        slides[1].querySelector('img').loading = 'eager';
        slider.addEventListener('animationend', (e) => e.animationName === 'slide-time' && show(at + 1));
        bars.forEach((bar, n) => bar.addEventListener('click', () => show(n)));
        $$('[data-step]', slider).forEach((b) => b.addEventListener('click', () => show(at + +b.dataset.step)));
        pause.addEventListener('click', () => setPause(!slider.classList.contains('is-paused')));
        slider.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') show(at - 1);
            if (e.key === 'ArrowRight') show(at + 1);
        });
        slider.addEventListener('focusin', (e) => hold(e.target.matches(':focus-visible')));
        slider.addEventListener('focusout', () => hold(false));
        slider.addEventListener('pointerover', (e) => e.pointerType === 'mouse' && hold(!!e.target.closest('a, button')));
        slider.addEventListener('pointerleave', () => hold(false));
        slider.addEventListener('touchstart', (e) => { startX = e.changedTouches[0].clientX; }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            const move = e.changedTouches[0].clientX - startX;
            if (Math.abs(move) > 50) show(at + (move < 0 ? 1 : -1));
        });
    }

    // Petites images (logos) : montrées entières, jamais étirées
    const fit = (img) => { if (img.naturalWidth && img.naturalWidth < 500) img.classList.add('is-small'); };
    const fitAll = () => $$('.card-img img, .detail-img img, .story-img img, .gallery img').forEach((img) => img.complete ? fit(img) : img.addEventListener('load', () => fit(img), { once: true }));
    fitAll();
    document.addEventListener('livewire:init', () => Livewire.hook('morphed', fitAll));

    document.addEventListener('click', async (e) => {
        // Agrandir une photo, puis passer aux autres photos du même album
        const zoom = e.target.closest('[data-zoom]');
        if (zoom) {
            const group = zoom.closest('.mosaic, .gallery, .detail');
            const all = group ? $$('[data-zoom]', group) : [zoom];
            let at = all.indexOf(zoom), startX = 0;
            const box = document.createElement('dialog');
            box.className = 'zoom';
            box.setAttribute('aria-label', say('Photo agrandie', 'Enlarged photo'));
            box.innerHTML = '<img alt=""><p aria-live="polite"></p><button type="button" class="zoom-close">' + say('Fermer', 'Close') + '</button>'
                + (all.length > 1 ? '<button type="button" class="zoom-prev" aria-label="' + say('Photo précédente', 'Previous photo') + '"></button><button type="button" class="zoom-next" aria-label="' + say('Photo suivante', 'Next photo') + '"></button>' : '');
            const img = box.querySelector('img');
            const show = (i) => {
                at = (i + all.length) % all.length;
                img.src = all[at].dataset.zoom;
                img.alt = all[at].dataset.caption ?? all[at].querySelector('img')?.alt ?? '';
                box.querySelector('p').textContent = [all[at].dataset.caption, all.length > 1 ? `${at + 1} / ${all.length}` : ''].filter(Boolean).join(', ');
            };
            show(at);
            box.addEventListener('click', (ev) => {
                if (ev.target.matches('.zoom-prev')) show(at - 1);
                else if (ev.target.matches('.zoom-next')) show(at + 1);
                else if (ev.target !== img) box.close();
            });
            box.addEventListener('keydown', (ev) => {
                if (ev.key === 'ArrowLeft') show(at - 1);
                if (ev.key === 'ArrowRight') show(at + 1);
            });
            box.addEventListener('touchstart', (ev) => { startX = ev.changedTouches[0].clientX; }, { passive: true });
            box.addEventListener('touchend', (ev) => {
                const move = ev.changedTouches[0].clientX - startX;
                if (all.length > 1 && Math.abs(move) > 50) show(at + (move < 0 ? 1 : -1));
            });
            box.addEventListener('close', () => { box.remove(); all[at].focus(); });
            document.body.append(box);
            box.showModal();
        }

        // Lire une vidéo sur place
        const video = e.target.closest('[data-video]');
        if (video) {
            const box = document.createElement('div');
            box.className = 'video';
            const frame = document.createElement('iframe');
            frame.src = `https://www.youtube-nocookie.com/embed/${video.dataset.video}?autoplay=1&rel=0`;
            frame.title = video.dataset.title;
            frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            frame.allowFullscreen = true;
            frame.referrerPolicy = 'strict-origin-when-cross-origin';
            box.append(frame);
            video.replaceWith(box);
            frame.focus();
        }

        // Partager la page
        const share = e.target.closest('[data-share]');
        if (share) {
            const url = location.href, title = share.dataset.share;
            if (navigator.share) return navigator.share({ title, url }).catch(() => {});
            try {
                await navigator.clipboard.writeText(url);
                share.querySelector('span').textContent = say('Lien copié', 'Link copied');
            } catch { prompt(say('Copiez ce lien :', 'Copy this link:'), url); }
        }
    });

    // Chiffres qui défilent à l'apparition
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const seen = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
            if (!isIntersecting) return;
            seen.unobserve(target);
            const end = +target.dataset.up, label = target.textContent, start = performance.now();
            const step = (now) => {
                const t = Math.min((now - start) / 1400, 1);
                target.textContent = t < 1 ? Math.round(end * (1 - (1 - t) ** 3)).toLocaleString(english ? 'en-US' : 'fr-FR') : label;
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }), { threshold: .6 });
        $$('[data-up]').forEach((el) => seen.observe(el));
    }

    // Compteur de caractères
    document.addEventListener('input', (e) => {
        if (e.target.matches('[data-count]')) e.target.closest('.field').querySelector('.counter span').textContent = e.target.value.length;
    });

    // Recherche d'adresses
    const search = document.querySelector('#address-search');
    if (search) {
        const plain = (s) => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
        const cities = $$('.city'), none = document.querySelector('#address-none');
        search.addEventListener('input', () => {
            const q = plain(search.value.trim());
            let found = 0;
            cities.forEach((city) => {
                const wholeCity = plain(city.querySelector('h2').textContent).includes(q);
                let any = false;
                $$('li', city).forEach((li) => { const ok = wholeCity || plain(li.textContent).includes(q); li.hidden = !ok; any ||= ok; });
                city.hidden = !any;
                if (any) found++;
            });
            none.hidden = found > 0;
        });
    }

    // Après un envoi refusé, aller au premier champ en erreur (une fois la page mise à jour par Livewire)
    let sent = false;
    document.addEventListener('submit', () => { sent = true; }, true);
    document.addEventListener('livewire:init', () => Livewire.hook('commit', ({ component, succeed }) => succeed(() => {
        if (!sent) return;
        setTimeout(() => {
            const field = component.el.querySelector('form .is-invalid');
            if (!field) return;
            sent = false;
            field.scrollIntoView({ block: 'center' });
            field.focus({ preventScroll: true });
        }, 80);
    })));
})();
