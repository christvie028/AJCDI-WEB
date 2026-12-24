const fs = require('fs');
const path = require('path');

const root = __dirname;
const output = path.join(root, 'dist');
const backendValue = process.env.AJCDI_RAILWAY_URL;
const siteValue = process.env.URL;
const staticExtensions = new Set(['.html', '.css', '.js', '.jpg', '.jpeg', '.png', '.svg', '.webp', '.ico', '.txt', '.xml']);
const backendPages = [
    'about.php',
    'accounts-admin.php',
    'dashboard.php',
    'documents.php',
    'domains.php',
    'index.php',
    'inscription.php',
    'login.php',
    'logout.php',
    'news.php',
    'partners.php',
    'projects-admin.php',
    'projects.php',
    'registrations.php',
    'staff.php',
    'team.php',
];

if (!backendValue) {
    throw new Error('Set AJCDI_RAILWAY_URL to the public HTTPS URL of the Railway PHP service.');
}

const backend = new URL(backendValue);
if (backend.protocol !== 'https:' || backend.username || backend.password || backend.pathname !== '/' || backend.search || backend.hash) {
    throw new Error('AJCDI_RAILWAY_URL must be an HTTPS origin without credentials, path, query, or fragment.');
}

const siteUrl = siteValue ? new URL(siteValue).origin : null;
fs.rmSync(output, { recursive: true, force: true });
fs.mkdirSync(output, { recursive: true });

for (const entry of fs.readdirSync(root, { withFileTypes: true })) {
    if (!entry.isFile() || entry.name === 'netlify-build.js' || !staticExtensions.has(path.extname(entry.name).toLowerCase())) {
        continue;
    }

    const sourcePath = path.join(root, entry.name);
    const destinationPath = path.join(output, entry.name);
    if (siteUrl && ['.html', '.xml'].includes(path.extname(entry.name).toLowerCase())) {
        const content = fs.readFileSync(sourcePath, 'utf8');
        fs.writeFileSync(destinationPath, content.split('https://christvie028.github.io/AJCDI-WEB/').join(`${siteUrl}/`));
    } else {
        fs.copyFileSync(sourcePath, destinationPath);
    }
}

const redirects = backendPages
    .map(page => `/${page} ${backend.origin}/${page} 200!`)
    .join('\n');
fs.writeFileSync(path.join(output, '_redirects'), `/contact.php /contact-netlify.html 200!\n${redirects}\n`);
