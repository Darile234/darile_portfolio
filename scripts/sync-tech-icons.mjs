/**
 * Copies a curated set of technology logos from the `simple-icons` package (CC0)
 * into resources/icons/tech/, plus an index used by the admin icon picker.
 * Run after adding a slug below:  node scripts/sync-tech-icons.mjs
 * Slugs: https://simpleicons.org
 */
import fs from 'node:fs';
import path from 'node:path';

const SLUGS = [
    'php', 'laravel', 'livewire', 'composer', 'javascript', 'typescript', 'html5', 'css',
    'tailwindcss', 'bootstrap', 'alpinedotjs', 'react', 'vuedotjs', 'inertia', 'nodedotjs', 'jquery', 'vite', 'npm',
    'mysql', 'mariadb', 'postgresql', 'sqlite', 'redis', 'firebase',
    'git', 'github', 'gitlab', 'linux', 'ubuntu', 'docker', 'nginx', 'apache', 'postman', 'figma',
    'python', 'dart', 'flutter', 'kotlin', 'swift', 'android', 'wordpress',
];

const src = path.resolve('node_modules/simple-icons/icons');
const dest = path.resolve('resources/icons/tech');
const data = JSON.parse(fs.readFileSync(path.resolve('node_modules/simple-icons/data/simple-icons.json'), 'utf8'));
const list = Array.isArray(data) ? data : data.icons;

const titleFor = (slug) => {
    const hit = list.find((i) => (i.slug ?? i.title.toLowerCase().replace(/[^a-z0-9]/g, '')) === slug);
    return hit ? hit.title : slug;
};

fs.mkdirSync(dest, { recursive: true });
const index = {};

for (const slug of SLUGS) {
    const file = path.join(src, `${slug}.svg`);
    if (!fs.existsSync(file)) {
        console.warn(`missing: ${slug}`);
        continue;
    }
    // Drop the <title> (the Blade component supplies accessible labels) and use currentColor.
    const svg = fs.readFileSync(file, 'utf8').replace(/<title>.*?<\/title>/, '').replace('<svg ', '<svg fill="currentColor" ');
    fs.writeFileSync(path.join(dest, `${slug}.svg`), svg);
    index[slug] = titleFor(slug);
}

fs.writeFileSync(path.join(dest, 'index.json'), JSON.stringify(index, null, 2) + '\n');
console.log(`Synced ${Object.keys(index).length} icons.`);
