(function () {
    var html = document.documentElement;
    var themes = ['light', 'dark', 'orange', 'aero', 'ciel'];
    var labels = {
        light: '🌊 Aero',
        dark: '🌙 Sombre',
        orange: '🍊 Orange',
        aero: '🏙️ Ville',
        ciel: '☁️ Ciel'
    };

    var saved = localStorage.getItem('theme');
    var current = themes.indexOf(saved) !== -1
        ? saved
        : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    html.setAttribute('data-theme', current);

    document.addEventListener('DOMContentLoaded', function () {
        var btn = document.getElementById('theme-btn');
        if (!btn) return;
        btn.textContent = labels[html.getAttribute('data-theme')];
        btn.addEventListener('click', function () {
            var now = html.getAttribute('data-theme');
            var next = themes[(themes.indexOf(now) + 1) % themes.length];
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            btn.textContent = labels[next];
        });
    });
})();
