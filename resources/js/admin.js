/**
 * Admin dashboard behaviour: mobile sidebar and password visibility toggles.
 */
export function initSidebar() {
    const sidebar = document.querySelector('[data-sidebar]');
    if (!sidebar) return;

    const toggle = document.querySelector('[data-sidebar-toggle]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const closeBtn = sidebar.querySelector('[data-sidebar-close]');

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop?.classList.toggle('hidden', !open);
        toggle?.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('overflow-hidden', open);
        if (open) closeBtn?.focus();
    };

    toggle?.addEventListener('click', () => setOpen(true));
    closeBtn?.addEventListener('click', () => { setOpen(false); toggle?.focus(); });
    backdrop?.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && toggle?.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });
}

export function initPasswordToggles(renderIcons) {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            btn.innerHTML = `<i data-lucide="${show ? 'eye-off' : 'eye'}" class="size-4"></i>`;
            renderIcons();
        });
    });
}
