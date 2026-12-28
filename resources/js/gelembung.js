// Gelembung mengiringi kursor asli. Warnanya mengikuti warung yang sedang ditunjuk.
const buat = () => {
    const el = document.createElement('div');
    el.className = 'gelembung';
    el.setAttribute('aria-hidden', 'true');
    document.body.append(el);
    return el;
};
const warna = (t) => {
    const w = t.closest?.('[class*="warna-"]');
    return w ? getComputedStyle(w).getPropertyValue('--w') : '';
};

if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const el = buat();
    let [x, y, tx, ty] = [0, 0, 0, 0];
    let jalan = false;
    const gerak = () => {
        x += (tx - x) * 0.2;
        y += (ty - y) * 0.2;
        jalan = Math.abs(tx - x) + Math.abs(ty - y) > 0.3;
        el.style.translate = `${x}px ${y}px`;
        if (jalan) requestAnimationFrame(gerak);
    };
    addEventListener('pointermove', (e) => {
        if (e.pointerType !== 'mouse') return;
        [tx, ty] = [e.clientX, e.clientY];
        if (!el.hasAttribute('data-nyala')) [x, y] = [tx, ty];
        el.toggleAttribute('data-nyala', !e.target.closest?.('input, select, textarea'));
        if (!jalan) {
            jalan = true;
            requestAnimationFrame(gerak);
        }
    }, { passive: true });
    addEventListener('pointerover', (e) => {
        el.toggleAttribute('data-besar', !!e.target.closest?.('a, button, summary, label, .warung, .leaflet-interactive'));
        el.style.setProperty('--g', warna(e.target));
    });
    addEventListener('pointerdown', () => el.setAttribute('data-tekan', ''));
    addEventListener('pointerup', () => el.removeAttribute('data-tekan'));
    document.documentElement.addEventListener('pointerleave', () => el.removeAttribute('data-nyala'));
}

// Layar sentuh: gelembung kecil pecah di titik yang diketuk.
addEventListener('click', (e) => {
    if (e.pointerType !== 'touch') return;
    const el = buat();
    el.classList.add('gelembung-sentuh');
    el.style.translate = `${e.clientX}px ${e.clientY}px`;
    el.style.setProperty('--g', warna(e.target));
    el.addEventListener('animationend', () => el.remove());
});
