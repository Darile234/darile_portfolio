# Darile Wilson — Portfolio (Laravel)

Personal portfolio + admin dashboard. Laravel 13, Blade, Tailwind CSS v4 (Vite), vanilla JS, Lucide icons, MariaDB/MySQL.

## Local toolchain (not on PATH — use full paths)
- PHP 8.4: `C:/Users/possi/tools/php84/php.exe`
- Composer: `C:/Users/possi/tools/php84/php.exe C:/Users/possi/tools/composer/composer.phar`
- Database: XAMPP MariaDB 10.4 (`C:/xampp/mysql/bin/`), not a Windows service — start from XAMPP Control Panel.
  DB `darile_portfolio`, app user `dw_app` (password only in `.env`).
- Node 22 / npm 10 are on PATH.

## Commands
- Dev server: `php artisan serve` (http://127.0.0.1:8000)
- Assets: `npm run dev` / `npm run build`
- Tests: `php artisan test`

## Design system
- Tokens in `resources/css/app.css` `@theme`: `ink`, `charcoal`, `gold`, `gold-muted`, `silver`, `white` (+ `line`, `ink-soft`, `gold-pale`).
- Light/dark mode: `<html data-theme="light|dark">` (default dark, saved in localStorage `dw-theme`, toggle `<x-theme-toggle />`, JS `resources/js/theme.js`). Light mode re-maps the same tokens in `app.css` (`ink` = page background, `white` = main text, `gold` deepened for contrast), so use tokens, not hex. Solid gold surfaces use `bg-gold-fill text-on-gold` (same in both modes). `light:` variant for rare differences.
- Fonts: `font-display` (Cormorant Garamond, headings), `font-sans` (Manrope). Self-hosted via the Vite fonts plugin + `@fonts`.
- Component classes: `container-dw`, `section`, `eyebrow`, `section-title` (+ `section-title-line`), `streak`, `btn-gold|outline|ghost|danger`, `card`, `card-hover`, `field`, `field-label`, `field-error`, `badge-gold|muted`, `reveal`.
- Icons: add the PascalCase name to `resources/js/icons.js`, then `<i data-lucide="kebab-name">`. Brand logos: `<x-brand-icon name="github" />`; tech logos `<x-tech-icon name="laravel" colored />` (both synced from simple-icons by `node scripts/sync-tech-icons.mjs`).
- Headline text: `<x-highlight :text="..." />` shows `*words*` in gold.
- Logo: `<x-logo />` (monogram + wordmark), files in `public/images/brand/`, `public/favicon.*`.

## Content rules
Never invent personal details, projects, qualifications, experience, contact info or social accounts for Darile. Use only what the owner has confirmed; otherwise leave empty/draft and ask. Never use a stand-in or generated portrait.
