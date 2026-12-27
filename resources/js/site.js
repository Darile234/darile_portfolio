/**
 * Public site behaviour: header state, mobile menu, single-submit forms, screenshot lightbox.
 */
export function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;
    const update = () => header.classList.toggle('shadow-[0_10px_40px_-20px_rgba(0,0,0,0.9)]', window.scrollY > 24);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

export function initMobileMenu(renderIcons) {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-menu]');
    if (!toggle || !menu) return;

    const setOpen = (open) => {
        menu.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        toggle.innerHTML = `<i data-lucide="${open ? 'x' : 'menu'}" class="size-6"></i>`;
        document.querySelector('[data-site-header]')?.classList.toggle('bg-ink', open);
        renderIcons();
    };

    toggle.addEventListener('click', () => setOpen(menu.hidden));
    menu.querySelectorAll('[data-menu-link]').forEach((a) => a.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !menu.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => e.matches && setOpen(false));
}

/** Header dropdowns: hover opens them on desktop; the chevron button toggles them for keyboard and touch. */
export function initDropdowns() {
    const dropdowns = [...document.querySelectorAll('[data-dropdown]')];
    if (!dropdowns.length) return;

    const setOpen = (dropdown, open) => {
        dropdown.toggleAttribute('data-open', open);
        dropdown.querySelector('[data-dropdown-toggle]')?.setAttribute('aria-expanded', String(open));
    };

    dropdowns.forEach((dropdown) => {
        dropdown.querySelector('[data-dropdown-toggle]')?.addEventListener('click', (e) => {
            e.stopPropagation();
            setOpen(dropdown, !dropdown.hasAttribute('data-open'));
        });
        dropdown.addEventListener('focusout', (e) => {
            if (!dropdown.contains(e.relatedTarget)) setOpen(dropdown, false);
        });
    });
    document.addEventListener('click', () => dropdowns.forEach((d) => setOpen(d, false)));
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        dropdowns.filter((d) => d.hasAttribute('data-open')).forEach((d) => {
            setOpen(d, false);
            d.querySelector('[data-dropdown-toggle]')?.focus();
        });
    });
}

/** Home page: highlights the header link of the section currently on screen. */
export function initScrollSpy() {
    const links = [...document.querySelectorAll('[data-nav-spy]')];
    const sections = links
        .map((link) => document.getElementById(link.dataset.navSpy))
        .filter((section, i, all) => section && all.indexOf(section) === i)
        .sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1));
    if (!document.getElementById('home') || sections.length < 2 || !('IntersectionObserver' in window)) return;

    const activate = (id) => links.forEach((link) => {
        const active = link.dataset.navSpy === id;
        link.toggleAttribute('data-active', active);
        if (link.getAttribute('href')?.startsWith('#')) {
            active ? link.setAttribute('aria-current', 'location') : link.removeAttribute('aria-current');
        }
    });

    const visible = new Map();
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => visible.set(entry.target.id, entry.isIntersecting ? entry.intersectionRatio : 0));
        // The section occupying the band around the top third of the viewport wins.
        const current = sections.find((s) => (visible.get(s.id) ?? 0) > 0);
        if (current) activate(current.id);
    }, { rootMargin: '-35% 0px -60% 0px', threshold: [0, 0.01] });
    sections.forEach((section) => observer.observe(section));
}

/** Show/hide toggles: <button data-disclosure="panel-id"> with an optional [data-disclosure-label]. */
export function initDisclosures() {
    document.querySelectorAll('[data-disclosure]').forEach((button) => {
        const panel = document.getElementById(button.dataset.disclosure);
        if (!panel) return;
        const label = button.querySelector('[data-disclosure-label]');
        const closedText = label?.textContent;
        button.addEventListener('click', () => {
            const open = panel.hidden;
            panel.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
            if (label) label.textContent = open ? 'Show less' : closedText;
            button.querySelector('svg')?.classList.toggle('rotate-90', open);
            if (open) panel.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible'));
        });
    });
}

/** Prevents double submissions: disables the button once the form is sent. */
export function initSubmitOnce() {
    document.querySelectorAll('[data-submit-once]').forEach((btn) => {
        btn.form?.addEventListener('submit', () => {
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');
        });
    });
}

/** Minimal accessible lightbox for project screenshots. */
export function initGallery(renderIcons) {
    const items = [...document.querySelectorAll('[data-gallery-item]')];
    if (!items.length) return;

    const dialog = document.createElement('dialog');
    dialog.className = 'm-auto max-h-[92vh] max-w-[92vw] bg-transparent p-0 backdrop:bg-black/90 backdrop:backdrop-blur-sm';
    dialog.setAttribute('aria-label', 'Screenshot viewer');
    dialog.innerHTML = `
        <figure class="relative">
            <img class="max-h-[80vh] max-w-[92vw] border border-line object-contain" alt="">
            <figcaption class="mt-3 text-center text-sm text-silver"></figcaption>
        </figure>
        <div class="mt-4 flex items-center justify-center gap-3">
            <button type="button" data-prev class="btn-outline btn-sm" aria-label="Previous screenshot"><i data-lucide="chevron-left" class="size-4"></i></button>
            <span data-count class="min-w-16 text-center text-xs tracking-[0.2em] text-silver"></span>
            <button type="button" data-next class="btn-outline btn-sm" aria-label="Next screenshot"><i data-lucide="chevron-right" class="size-4"></i></button>
            <button type="button" data-close class="btn-gold btn-sm ml-4" aria-label="Close"><i data-lucide="x" class="size-4"></i></button>
        </div>`;
    document.body.appendChild(dialog);
    renderIcons();

    const img = dialog.querySelector('img');
    const caption = dialog.querySelector('figcaption');
    const count = dialog.querySelector('[data-count]');
    let index = 0;

    const show = (i) => {
        index = (i + items.length) % items.length;
        const item = items[index];
        img.src = item.href;
        img.alt = item.querySelector('img')?.alt ?? '';
        caption.textContent = item.dataset.caption || '';
        count.textContent = `${index + 1} / ${items.length}`;
    };

    items.forEach((item, i) => item.addEventListener('click', (e) => {
        e.preventDefault();
        show(i);
        dialog.showModal();
    }));
    dialog.querySelector('[data-prev]').addEventListener('click', () => show(index - 1));
    dialog.querySelector('[data-next]').addEventListener('click', () => show(index + 1));
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (e) => e.target === dialog && dialog.close());
    dialog.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
    });
}
