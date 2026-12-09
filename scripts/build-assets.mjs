import { createHash } from 'node:crypto';
import fs from 'node:fs/promises';
import path from 'node:path';
import autoprefixer from 'autoprefixer';
import postcss from 'postcss';
import tailwindcss from 'tailwindcss';

const root = process.cwd();
const buildDir = path.join(root, 'public', 'build');
const assetsDir = path.join(buildDir, 'assets');

await fs.rm(buildDir, { recursive: true, force: true });
await fs.mkdir(assetsDir, { recursive: true });

// 1. Build Tailwind CSS via pure-JS PostCSS
const cssInputPath = path.join(root, 'resources', 'css', 'app.css');
const cssSource = await fs.readFile(cssInputPath, 'utf8');
const cssResult = await postcss([
    tailwindcss(path.join(root, 'tailwind.config.js')),
    autoprefixer(),
]).process(cssSource, { from: cssInputPath });

const cssHash = createHash('sha256').update(cssResult.css).digest('hex').slice(0, 8);
const cssFileName = `app-${cssHash}.css`;
await fs.writeFile(path.join(assetsDir, cssFileName), cssResult.css, 'utf8');

// 2. Bundle Alpine.js CDN build (self-starting, zero external network dependencies)
const alpinePath = path.join(root, 'node_modules', 'alpinejs', 'dist', 'cdn.min.js');
const jsSource = await fs.readFile(alpinePath, 'utf8');
const jsHash = createHash('sha256').update(jsSource).digest('hex').slice(0, 8);
const jsFileName = `app-${jsHash}.js`;
await fs.writeFile(path.join(assetsDir, jsFileName), jsSource, 'utf8');

// 3. Write Vite-compatible manifest.json for Laravel @vite()
const manifest = {
    'resources/css/app.css': {
        file: `assets/${cssFileName}`,
        src: 'resources/css/app.css',
        isEntry: true,
    },
    'resources/js/app.js': {
        file: `assets/${jsFileName}`,
        name: 'app',
        src: 'resources/js/app.js',
        isEntry: true,
    },
};

await fs.writeFile(
    path.join(buildDir, 'manifest.json'),
    JSON.stringify(manifest, null, 2),
    'utf8'
);

console.log(`Built assets: ${cssFileName}, ${jsFileName}`);
