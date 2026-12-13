(function () {
    document.addEventListener('DOMContentLoaded', function () {
        var fx = document.getElementById('sky-fx');
        if (!fx) return;

        function layer(depth) {
            var l = document.createElement('div');
            l.className = 'sky-layer';
            l.dataset.depth = depth;
            fx.appendChild(l);
            return l;
        }
        var lSun = layer(12), lCloud = layer(28), lSpark = layer(45);

        // soleil et rayons
        var sun = document.createElement('div'); sun.className = 'sky-sun';
        var rays = document.createElement('div'); rays.className = 'sky-rays';
        lSun.appendChild(sun); lSun.appendChild(rays);

        // nuages
        for (var i = 0; i < 7; i++) {
            var c = document.createElement('div');
            c.className = 'sky-cloud';
            c.style.setProperty('--w', (28 + Math.random() * 26) + 'vw');
            c.style.setProperty('--h', (12 + Math.random() * 12) + 'vh');
            c.style.setProperty('--o', (0.35 + Math.random() * 0.35).toFixed(2));
            c.style.top = (Math.random() * 62) + 'vh';
            c.style.animationDuration = (90 + Math.random() * 90) + 's';
            c.style.animationDelay = (-Math.random() * 150) + 's';
            lCloud.appendChild(c);
        }

        // scintillements : ils changent de place à chaque cycle
        function place(s) {
            s.style.left = (Math.random() * 96) + 'vw';
            s.style.top = (Math.random() * 92) + 'vh';
        }
        for (var j = 0; j < 22; j++) {
            var s = document.createElement('div');
            s.className = 'sky-sparkle';
            s.style.setProperty('--s', (14 + Math.random() * 26) + 'px');
            s.style.animationDuration = (3 + Math.random() * 4) + 's';
            s.style.animationDelay = (-Math.random() * 7) + 's';
            place(s);
            s.addEventListener('animationiteration', function (e) { place(e.target); });
            lSpark.appendChild(s);
        }

        // parallaxe : les couches bougent avec la souris
        var layers = [lSun, lCloud, lSpark], tick = false, mx = 0, my = 0;
        window.addEventListener('mousemove', function (e) {
            mx = (e.clientX / window.innerWidth - 0.5) * 2;
            my = (e.clientY / window.innerHeight - 0.5) * 2;
            if (tick) return;
            tick = true;
            requestAnimationFrame(function () {
                if (document.documentElement.getAttribute('data-theme') === 'ciel') {
                    layers.forEach(function (l) {
                        var d = +l.dataset.depth;
                        l.style.transform = 'translate(' + (-mx * d) + 'px,' + (-my * d) + 'px)';
                    });
                }
                tick = false;
            });
        });
    });
})();