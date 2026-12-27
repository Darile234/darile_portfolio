/**
 * Copies logos from the `simple-icons` package (CC0) into the project:
 *  - resources/icons/tech/   technology logos for skills (+ index.json with name and brand colour)
 *  - resources/icons/brands/ social platform logos used by <x-brand-icon>
 * Run after editing the lists below:  node scripts/sync-tech-icons.mjs
 * Slugs: https://simpleicons.org
 */
import fs from 'node:fs';
import path from 'node:path';

const TECH = [
    'php', 'laravel', 'livewire', 'composer', 'javascript', 'typescript', 'html5', 'css',
    'tailwindcss', 'bootstrap', 'alpinedotjs', 'react', 'vuedotjs', 'inertia', 'nodedotjs', 'jquery', 'vite', 'npm',
    'mysql', 'mariadb', 'postgresql', 'sqlite', 'redis', 'firebase',
    'git', 'github', 'gitlab', 'linux', 'ubuntu', 'docker', 'nginx', 'apache', 'postman', 'figma',
    'python', 'dart', 'flutter', 'kotlin', 'swift', 'android', 'wordpress',
];
const BRANDS = ['github', 'x', 'facebook', 'instagram', 'youtube', 'telegram', 'whatsapp', 'tiktok'];

const src = path.resolve('node_modules/simple-icons/icons');
const data = JSON.parse(fs.readFileSync(path.resolve('node_modules/simple-icons/data/simple-icons.json'), 'utf8'));
const list = Array.isArray(data) ? data : data.icons;
const slugOf = (i) => i.slug ?? i.title.toLowerCase().replace(/\+/g, 'plus').replace(/\./g, 'dot').replace(/[^a-z0-9]/g, '');
const meta = (slug) => list.find((i) => slugOf(i) === slug);

/** Brand colours too dark to see on the black background are shown in white. */
function displayColour(hex) {
    const [r, g, b] = [0, 2, 4].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255)
        .map((c) => (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4));
    return 0.2126 * r + 0.7152 * g + 0.0722 * b < 0.06 ? '#FFFFFF' : `#${hex}`;
}

function copy(slugs, dir, withIndex) {
    const dest = path.resolve(dir);
    fs.mkdirSync(dest, { recursive: true });
    const index = {};
    for (const slug of slugs) {
        const file = path.join(src, `${slug}.svg`);
        if (!fs.existsSync(file)) { console.warn(`missing: ${slug}`); continue; }
        const svg = fs.readFileSync(file, 'utf8').replace(/<title>.*?<\/title>/, '').replace('<svg ', '<svg fill="currentColor" ');
        fs.writeFileSync(path.join(dest, `${slug}.svg`), svg);
        const m = meta(slug);
        index[slug] = { name: m?.title ?? slug, color: m?.hex ? displayColour(m.hex) : '#FFFFFF' };
    }
    if (withIndex) fs.writeFileSync(path.join(dest, 'index.json'), JSON.stringify(index, null, 2) + '\n');
    console.log(`${dir}: ${Object.keys(index).length} icons`);
}

copy(TECH, 'resources/icons/tech', true);
copy(BRANDS, 'resources/icons/brands', false);
