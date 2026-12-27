import { createIcons } from 'lucide';
import * as icons from './icons';
import { initSidebar, initPasswordToggles, initConfirmations, initFileInputs, initAutoSubmit, initCvPreview, initCopyButtons } from './admin';
import { initThemeToggle } from './theme';
import { initHeader, initMobileMenu, initDropdowns, initScrollSpy, initDisclosures, initSubmitOnce, initGallery } from './site';

document.documentElement.classList.remove('no-js');

/**
 * Lucide icons: any <i data-lucide="name"></i> is replaced with an inline SVG.
 */
function renderIcons() {
    createIcons({ icons, attrs: { 'stroke-width': 1.5, 'aria-hidden': 'true' } });
}

/**
 * Scroll reveal: elements with .reveal fade in once when they enter the viewport.
 */
function initReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.1 },
    );
    items.forEach((el) => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', () => {
    renderIcons();
    initThemeToggle();
    initReveal();
    initSidebar();
    initPasswordToggles(renderIcons);
    initConfirmations();
    initFileInputs();
    initAutoSubmit();
    initCvPreview();
    initCopyButtons();
    initHeader();
    initMobileMenu(renderIcons);
    initDropdowns();
    initScrollSpy();
    initDisclosures();
    initSubmitOnce();
    initGallery(renderIcons);
});

window.DW = { renderIcons };
