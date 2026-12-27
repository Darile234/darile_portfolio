/**
 * Light / dark mode.
 * The choice is applied before first paint by the inline script in partials/head.blade.php
 * (default: dark). Buttons with [data-theme-toggle] switch it and remember it in localStorage.
 */
const STORAGE_KEY = 'dw-theme';
const THEME_COLORS = { dark: '#080808', light: '#FAF7EF' };

function currentTheme() {
    return document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', THEME_COLORS[theme]);
    try {
        localStorage.setItem(STORAGE_KEY, theme);
    } catch {
        // Storage unavailable (private mode): the choice lasts for this page only.
    }
    syncButtons();
}

function syncButtons() {
    const light = currentTheme() === 'light';
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(light));
        button.setAttribute('aria-label', light ? 'Switch to dark mode' : 'Switch to light mode');
        button.setAttribute('title', light ? 'Dark mode' : 'Light mode');
    });
}

export function initThemeToggle() {
    syncButtons();
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => applyTheme(currentTheme() === 'light' ? 'dark' : 'light'));
    });
}
