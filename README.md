<p align="center">
  <img src="public/images/brand/dw-icon-512.png" alt="DW monogram" width="96">
</p>

<h1 align="center">Darile Wilson — Portfolio</h1>

<p align="center"><em>Dream Big. Build Better.</em></p>

The source code of my personal portfolio website and its admin dashboard, built with Laravel.
Visitors can browse my projects, skills, experience and education, download my CV and send me
a message. I manage all of that content from a secure dashboard, without touching the code.

## Features

**Public website**
- One-page home with Hero, About, Skills, Featured Projects, Experience, Education and Contact sections
- Project listing with category filters, plus a detail page for each project with a gallery
- Light and dark mode (remembers the visitor's choice)
- Contact form with validation, spam protection (honeypot and rate limiting) and CSRF protection
- CV download, Terms & Conditions and Privacy Policy pages, branded error pages
- SEO: meta and Open Graph tags, JSON-LD, `sitemap.xml` and an environment-aware `robots.txt`
- Responsive from 320 px phones to wide desktops, keyboard accessible, with responsive WebP images

**Admin dashboard** (`/admin`)
- Manage projects (cover image, gallery, technologies, links, draft/published, featured), skills,
  experience, education and the About section
- CV Management: upload, preview, replace, switch between and delete PDF versions
- Inbox for contact messages, site settings and social links, an activity log and account security
- Launch checklist showing what content is still missing

**Security**
- Strict Content Security Policy with nonces, HSTS in production, X-Frame-Options and a Referrer-Policy
- Admin-only routes, login rate limiting, encrypted sessions
- Uploaded images are re-encoded server-side, and CVs are stored outside the public folder

## Tech stack

| Layer | Tools |
|---|---|
| Backend | PHP 8.4, Laravel 13 |
| Database | MySQL / MariaDB |
| Frontend | Blade, Tailwind CSS v4, vanilla JavaScript, Vite |
| Icons and fonts | Lucide, Simple Icons, self-hosted Cormorant Garamond and Manrope |
| Testing | PHPUnit (feature tests), Laravel Pint |

## Run it locally

Requirements: PHP 8.3+ with the GD extension (WebP support), Composer, Node 20+ and MySQL or MariaDB.

```bash
git clone https://github.com/Darile234/darile_portfolio.git
cd darile_portfolio

composer install
cp .env.example .env          # then fill in your database credentials
php artisan key:generate

php artisan migrate --seed    # tables, default settings and starter (draft) content
php artisan storage:link
php artisan admin:create      # create your dashboard login (password is typed, never stored in code)

npm install
npm run build                 # or `npm run dev` while working on the front end

php artisan serve             # http://127.0.0.1:8000, dashboard at /admin
```

## Tests

The tests use a separate database, `darile_portfolio_test` (see `phpunit.xml`), which is wiped on
every run. Create it first, then:

```bash
php artisan test
```

## Deployment

See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) for the production guide. It covers server requirements,
environment settings, HTTPS, moving content and uploads, caching and a post-launch checklist.

## Project structure

```
app/
  Http/Controllers/Site    public pages, contact form, CV download, SEO
  Http/Controllers/Admin   dashboard sections
  Services/ImageProcessor  resizing and WebP versions of uploaded images
resources/
  css/app.css              design tokens (palette, fonts) and component classes
  js/                      site, admin and theme scripts
  views/site               public pages and partials
  views/admin              dashboard pages
routes/web.php, admin.php
docs/DEPLOYMENT.md
```

---

© Darile Wilson. All rights reserved.
