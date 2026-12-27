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

/** Asks for confirmation before submitting forms marked with data-confirm (e.g. deletions). */
export function initConfirmations() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
}

/** Shows the chosen file name(s) in custom file inputs. */
export function initFileInputs() {
    document.querySelectorAll('[data-file-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const label = input.closest('div')?.querySelector('[data-file-label]');
            if (!label) return;
            const files = [...input.files];
            label.textContent = files.length === 0 ? 'Choose a file…'
                : files.length === 1 ? files[0].name : `${files.length} files selected`;
        });
    });
}

/** Submits the parent form when a [data-autosubmit] control changes (e.g. list filters). */
export function initAutoSubmit() {
    document.querySelectorAll('[data-autosubmit]').forEach((el) => {
        el.addEventListener('change', () => el.form?.requestSubmit());
    });
}
