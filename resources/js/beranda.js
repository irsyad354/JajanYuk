const form = document.getElementById('form-cari');
const kepala = document.querySelector('.kepala');
const lembar = document.getElementById('konten');
const pindah = document.querySelector('.pindah');

// Kepala diberi latar begitu lembaran daftar lewat di bawahnya, dan tombol kembali ke peta baru muncul saat petanya tertutup.
const tandai = () => {
    const atas = lembar.getBoundingClientRect().top;
    kepala.toggleAttribute('data-padat', atas < kepala.offsetHeight);
    pindah.hidden = atas > innerHeight * 0.3;
};
addEventListener('scroll', tandai, { passive: true });
addEventListener('resize', tandai);
tandai();
const keDaftar = () => scrollBy({ top: document.getElementById('hasil').getBoundingClientRect().top - kepala.offsetHeight - 16, behavior: halus() });
const halus = () => (matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');
pindah.addEventListener('click', () => scrollTo({ top: 0, behavior: halus() }));

let batal = null;
async function muat(url, simpan = true) {
    batal?.abort();
    batal = new AbortController();
    const hasil = document.getElementById('hasil');
    hasil.setAttribute('aria-busy', 'true');
    hasil.querySelector('[data-jumlah]').textContent = 'Mencari...';
    try {
        const res = await fetch(url, { signal: batal.signal });
        if (!res.ok) throw new Error(res.status);
        const baru = new DOMParser().parseFromString(await res.text(), 'text/html');
        hasil.replaceWith(baru.getElementById('hasil'));
        document.getElementById('galat-harga').innerHTML = baru.getElementById('galat-harga').innerHTML;
        const cfg = JSON.parse(baru.querySelector('[data-peta]').dataset.peta);
        document.querySelector('[data-peta]')._isi?.(cfg.tempat);
        if (simpan) history.replaceState(null, '', url);
    } catch (e) {
        if (e.name === 'AbortError') return;
        hasil.removeAttribute('aria-busy');
        hasil.querySelector('[data-jumlah]').textContent = 'Belum bisa memuat hasil. Periksa internet, lalu coba lagi.';
    }
}

const alamat = () => {
    const data = new URLSearchParams([...new FormData(form)].filter(([, v]) => v !== ''));
    if (data.get('urut') === 'terbaru') data.delete('urut');
    return form.action.split('#')[0] + (data.size ? '?' + data : '');
};
let tunda;
const jadwalkan = () => {
    clearTimeout(tunda);
    tunda = setTimeout(() => muat(alamat()), 300);
};
document.querySelectorAll('[form="form-cari"], [data-rentang] input[type="range"]').forEach((el) => el.addEventListener('change', jadwalkan));
document.querySelectorAll('[data-harga]').forEach((el) => el.addEventListener('input', jadwalkan));
form.addEventListener('submit', (e) => {
    e.preventDefault();
    clearTimeout(tunda);
    document.activeElement?.blur();
    muat(alamat()).then(() => matchMedia('(max-width: 1023px)').matches && keDaftar());
});
