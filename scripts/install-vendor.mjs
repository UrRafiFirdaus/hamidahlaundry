/**
 * Mengunduh library frontend yang belum ada di public/adminlte4/vendor
 * (Bootstrap Icons, SweetAlert2, Chart.js, OverlayScrollbars, font Source Sans 3)
 * lalu menyalinnya ke folder vendor, sehingga website tidak butuh CDN lagi.
 *
 * Jalankan dari root project (perlu Node.js + internet, sekali saja):
 *     node scripts/install-vendor.mjs
 *
 * Tidak mengubah package.json project (memakai folder sementara .vendor-tmp).
 */
import { execSync } from 'node:child_process';
import { cpSync, mkdirSync, readdirSync, rmSync } from 'node:fs';
import { dirname, join } from 'node:path';

const root = process.cwd();
const tmp = join(root, '.vendor-tmp');
const nm = join(tmp, 'node_modules');
const out = join(root, 'public', 'adminlte4', 'vendor');

const packages = [
    'bootstrap-icons@1.13.1',
    'sweetalert2@10',
    'chart.js@4.5.1',
    'overlayscrollbars@2.11.0',
    '@fontsource/source-sans-3@5.0.12',
];

mkdirSync(tmp, { recursive: true });
execSync(`npm install --no-save --no-package-lock --no-audit --no-fund --prefix "${tmp}" ${packages.join(' ')}`, {
    stdio: 'inherit',
});

const copy = (from, to) => {
    mkdirSync(dirname(join(out, to)), { recursive: true });
    cpSync(join(nm, from), join(out, to), { recursive: true });
    console.log('  OK  vendor/' + to);
};

copy('bootstrap-icons/font', 'bootstrap-icons'); // berisi bootstrap-icons.min.css + fonts/
copy('sweetalert2/dist/sweetalert2.min.js', 'sweetalert2/sweetalert2.min.js');
copy('sweetalert2/dist/sweetalert2.min.css', 'sweetalert2/sweetalert2.min.css');
copy('chart.js/dist/chart.umd.min.js', 'chartjs/chart.umd.min.js');
copy('overlayscrollbars/browser/overlayscrollbars.browser.es6.min.js', 'overlayscrollbars/overlayscrollbars.browser.es6.min.js');
copy('overlayscrollbars/styles/overlayscrollbars.min.css', 'overlayscrollbars/overlayscrollbars.min.css');

// Font: ambil CSS + hanya subset latin (file lengkap sangat banyak)
copy('@fontsource/source-sans-3/index.css', 'source-sans-3/index.css');
const filesDir = join(nm, '@fontsource', 'source-sans-3', 'files');
for (const f of readdirSync(filesDir)) {
    if (/^source-sans-3-latin-\d+-(normal|italic)\.woff2?$/.test(f)) {
        copy(join('@fontsource/source-sans-3/files', f), join('source-sans-3/files', f));
    }
}

rmSync(tmp, { recursive: true, force: true });
console.log('\nSelesai. Library sudah tersimpan lokal di public/adminlte4/vendor');
