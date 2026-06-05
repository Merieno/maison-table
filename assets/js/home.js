/* Maison Table — homepage atmosphere */
(function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const glow = document.querySelector('.hero-glow');
    const bg   = document.querySelector('.hero-bg');
    const hero = document.querySelector('.hero');
    if (!hero) return;

    let mx = 0, my = 0, sy = 0;

    // cursor drift
    hero.addEventListener('mousemove', (e) => {
        const r = hero.getBoundingClientRect();
        mx = ((e.clientX - r.left) / r.width  - 0.5) * 26;
        my = ((e.clientY - r.top)  / r.height - 0.5) * 26;
        apply();
    });

    // scroll parallax
    window.addEventListener('scroll', () => { sy = window.scrollY * 0.18; apply(); }, { passive: true });

    function apply() {
        if (glow) glow.style.transform = `translate3d(${mx}px, ${my + sy}px, 0)`;
        if (bg)   bg.style.transform   = `translate3d(${mx * -0.3}px, ${sy * 0.5}px, 0) scale(1.05)`;
    }
})();
