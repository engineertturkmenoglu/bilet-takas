import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.toggleTheme = function () {
    const html = document.documentElement;
    const isDark = html.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
};

Alpine.start();
