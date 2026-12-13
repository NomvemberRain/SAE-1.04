(function () {
    document.addEventListener('DOMContentLoaded', function () {
        var box = document.getElementById('bubbles');
        if (!box) return;
        for (var i = 0; i < 26; i++) {
            var b = document.createElement('span');
            b.className = 'bubble';
            var size = 14 + Math.random() * 80;
            b.style.width = b.style.height = size + 'px';
            b.style.left = Math.random() * 100 + '%';
            b.style.setProperty('--dx', (Math.random() * 120 - 60) + 'px');
            b.style.animationDuration = (14 + Math.random() * 18) + 's';
            b.style.animationDelay = (-Math.random() * 30) + 's';
            box.appendChild(b);
        }
    });
})();