const panggung = document.querySelector('[data-panggung]');
const tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Contoh pencarian diketik di placeholder, berhenti begitu kolomnya dipakai.
const kolom = document.querySelector('[data-ketik]');
if (document.documentElement.classList.contains('pembuka')) {
    const teks = kolom.placeholder;
    let i = 0;
    kolom.placeholder = '';
    const ketik = () => {
        i = document.activeElement === kolom ? teks.length : i + 1;
        kolom.placeholder = teks.slice(0, i);
        if (i < teks.length) setTimeout(ketik, 55);
    };
    setTimeout(ketik, 1250);
}

if (panggung) {
    const isi = [...panggung.querySelectorAll('[data-kategori]')];
    const piring = [...panggung.querySelectorAll('.utama img')];
    const info = [...panggung.querySelectorAll('[data-info] a')];
    const jeda = panggung.querySelector('[data-jeda]');
    const n = isi.length;
    let kini = 0;
    let jam = null;

    const pilih = (ke) => {
        kini = (ke + n) % n;
        isi.forEach((el, i) => {
            let o = (i - kini + n) % n;
            if (o > n / 2) o -= n;
            // Yang pindah dari ujung ke ujung tidak boleh melintas di depan layar.
            const jauh = Math.abs(o - Number(el.style.getPropertyValue('--o'))) > n / 2;
            el.style.transition = jauh ? 'none' : '';
            el.style.setProperty('--o', o);
            if (o === 0) el.dataset.sembunyi = 'tengah';
            else el.toggleAttribute('data-sembunyi', Math.abs(o) > 3);
        });
        piring.forEach((el, i) => el.toggleAttribute('data-tampil', i === kini));
        info.forEach((el, i) => (el.hidden = i !== kini));
        panggung.className = panggung.className.replace(/warna-\d/, 'warna-' + isi[kini].dataset.warna);
    };

    const jalan = (nyala) => {
        clearInterval(jam);
        jam = nyala ? setInterval(() => !document.hidden && !panggung.matches(':has(.busur:hover, .utama-info :focus-visible, .busur-isi:focus-visible)') && pilih(kini + 1), 3200) : null;
        jeda.querySelector('i').className = nyala ? 'fa-solid fa-pause' : 'fa-solid fa-play';
        jeda.querySelector('span').textContent = nyala ? 'Hentikan putaran' : 'Jalankan putaran';
        // Dibacakan hanya saat orangnya sendiri yang mengganti.
        panggung.querySelector('[data-info]').setAttribute('aria-live', nyala ? 'off' : 'polite');
    };
    const sendiri = (ke) => {
        jalan(false);
        pilih(ke);
    };

    isi.forEach((el, i) =>
        el.addEventListener('click', () => {
            const papanKetik = el.matches(':focus-visible');
            sendiri(i);
            if (papanKetik) info[i].focus();
        }),
    );
    panggung.querySelectorAll('[data-putar]').forEach((b) => b.addEventListener('click', () => sendiri(kini + Number(b.dataset.putar))));
    jeda.addEventListener('click', () => jalan(!jam));

    let x0 = null;
    const busur = panggung.querySelector('.busur');
    busur.addEventListener('touchstart', (e) => (x0 = e.touches[0].clientX), { passive: true });
    busur.addEventListener('touchend', (e) => {
        const d = e.changedTouches[0].clientX - x0;
        if (Math.abs(d) > 40) sendiri(kini + (d < 0 ? 1 : -1));
    });

    jalan(false);
    if (!tenang) setTimeout(() => jalan(true), document.documentElement.classList.contains('pembuka') ? 2200 : 0);
}
