// Horloge en direct (pastille en haut à gauche)
(function () {
    var el = document.getElementById('clock');
    if (!el) return;
    function tick() { el.textContent = new Date().toLocaleTimeString('fr-FR'); }
    tick();
    setInterval(tick, 1000);
})();
