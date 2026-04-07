const fs = require('fs');
const path = require('path');

const roles = ['admin', 'kesiswaan', 'kepsek', 'guru', 'walas', 'bk', 'siswa', 'ortu'];

roles.forEach(role => {
    const file = path.join(__dirname, 'resources', 'views', role, 'partials', 'sidebar.blade.php');
    if (fs.existsSync(file)) {
        console.log('Processing: ' + file);
        let content = fs.readFileSync(file, 'utf8');
        
        // Remove the wrapper
        content = content.replace(/<div id="layoutSidenav_nav">\s*<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">\s*<div class="sb-sidenav-menu">\s*<div class="nav">/g, '');
        content = content.replace(/<\/div>\s*<\/div>\s*<\/nav>\s*<\/div>/g, '');
        
        // Use a more robust regex or simple replacements for wrapper start/end
        content = content.replace(/<div id="layoutSidenav_nav">/g, '');
        content = content.replace(/<nav class="sb-sidenav accordion[^>]*>/g, '');
        content = content.replace(/<div class="sb-sidenav-menu">/g, '');
        content = content.replace(/<div class="nav">/g, '');
        
        // Replace headings
        content = content.replace(/<div class="sb-sidenav-menu-heading">(.*?)<\/div>/g, '<div class="text-xs font-bold leading-6 text-slate-400 px-2 uppercase tracking-wider mt-4 mb-2">$1</div>');
        
        // Replace links
        content = content.replace(/<a class="nav-link"[^>]*href="(.*?)"[^>]*>([\s\S]*?)<\/a>/g, (match, href, innerHTML) => {
            let iconMatch = innerHTML.match(/<i class="(.*?)"><\/i>/);
            let icon = iconMatch ? iconMatch[1] : 'fas fa-circle';
            
            // Clean up innerHTML to extract text properly
            let text = innerHTML.replace(/<div class="sb-nav-link-icon">[\s\S]*?<\/div>/g, '').trim();
            
            return `<a href="${href}" class="group flex w-full items-center gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
    <i class="${icon} text-lg text-slate-400 group-hover:text-indigo-400 w-6 text-center origin-center"></i>
    <span>${text}</span>
</a>`;
        });
        
        fs.writeFileSync(file, content);
    }
});
console.log('Done.');
