import '@fortawesome/fontawesome-free/css/all.min.css';

const PLACEHOLDER = '/images/piring/nasi.svg';

// Foto gagal dimuat diganti placeholder tanpa menggeser tata letak (FR-04.4).
document.addEventListener(
    'error',
    (e) => {
        const img = e.target;
        if (img instanceof HTMLImageElement && !img.dataset.gagal && !img.classList.contains('leaflet-tile')) {
            img.dataset.gagal = '1';
            img.src = PLACEHOLDER;
        }
    },
    true,
);

// Toggle elemen sederhana: <button data-toggle="#id">.
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle]');
    if (!btn) return;
    const target = document.querySelector(btn.dataset.toggle);
    if (!target) return;
    const hidden = target.classList.toggle('hidden');
    btn.setAttribute('aria-expanded', String(!hidden));
});

// Laci menu: situs publik dan panel admin memakai perilaku yang sama.
// Bagian lain halaman dibuat inert supaya Tab tidak keluar dari laci.
const akar = document.documentElement;
let tutupLaci = null;
function pasangLaci(laci, pembuka, penutup) {
    if (!laci || !pembuka) return;
    const lain = [...document.body.children].filter((el) => !el.contains(laci) && el.tagName !== 'SCRIPT');
    const isi = document.getElementById('konten');
    const atur = (buka) => {
        laci.toggleAttribute('data-terbuka', buka);
        pembuka.setAttribute('aria-expanded', String(buka));
        document.body.classList.toggle('tanpa-gulir', buka);
        [...lain, isi].forEach((el) => (el.inert = buka));
        if (buka) {
            const tirai = document.createElement('div');
            tirai.className = 'tirai';
            tirai.addEventListener('click', () => atur(false));
            document.body.append(tirai);
            tutupLaci = () => atur(false);
            laci.focus();
        } else {
            document.querySelector('.tirai')?.remove();
            tutupLaci = null;
            pembuka.focus();
        }
    };
    pembuka.addEventListener('click', () => atur(true));
    penutup?.addEventListener('click', () => atur(false));
}
pasangLaci(document.getElementById('menu-situs'), document.querySelector('[data-menu-buka]'), document.querySelector('[data-menu-tutup]'));
pasangLaci(document.getElementById('sidebar'), document.querySelector('[data-laci-buka]'), document.querySelector('[data-laci-tutup]'));
document.addEventListener('keydown', (e) => e.key === 'Escape' && tutupLaci?.());
if (document.getElementById('sidebar')) {
    matchMedia('(min-width: 1024px)').addEventListener('change', (e) => e.matches && tutupLaci?.());
}

// Menu panel di laptop bisa dikecilkan menjadi deretan ikon.
const ringkas = document.querySelector('[data-menu-ringkas]');
ringkas?.setAttribute('aria-expanded', String(!akar.classList.contains('menu-ringkas')));
ringkas?.addEventListener('click', () => {
    const kecil = akar.classList.toggle('menu-ringkas');
    ringkas.setAttribute('aria-expanded', String(!kecil));
    try {
        localStorage.setItem('sidebar', kecil ? 'tutup' : 'buka');
    } catch {}
});

// Penggeser harga dan kolom angka saling mengikuti. Ujung penggeser berarti tanpa batas.
document.querySelectorAll('[data-rentang]').forEach((kotak) => {
    const [gMin, gMax] = kotak.querySelectorAll('input[type="range"]');
    const [min, max] = ['min', 'max'].map((n) => kotak.querySelector(`[data-harga="${n}"]`));
    const batas = Number(gMax.max);
    const gambar = () => {
        const jalur = gMin.closest('.rentang');
        jalur.style.setProperty('--a', (gMin.value / batas) * 100);
        jalur.style.setProperty('--b', (gMax.value / batas) * 100);
        gMin.style.zIndex = Number(gMin.value) > batas / 2 ? 2 : 1;
        const rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
        gMin.setAttribute('aria-valuetext', rp(gMin.value));
        gMax.setAttribute('aria-valuetext', Number(gMax.value) === batas ? 'Tanpa batas' : rp(gMax.value));
    };
    const kabari = (el) => el.dispatchEvent(new Event('input', { bubbles: true }));
    gMin.addEventListener('input', (e) => {
        e.stopPropagation();
        if (Number(gMin.value) > Number(gMax.value)) gMin.value = gMax.value;
        min.value = Number(gMin.value) === 0 ? '' : gMin.value;
        kabari(min);
    });
    gMax.addEventListener('input', (e) => {
        e.stopPropagation();
        if (Number(gMax.value) < Number(gMin.value)) gMax.value = gMin.value;
        max.value = Number(gMax.value) === batas ? '' : gMax.value;
        kabari(max);
    });
    const dariKolom = () => {
        gMin.value = Number(min.value) || 0;
        gMax.value = max.value === '' || Number.isNaN(Number(max.value)) ? batas : Number(max.value);
        gambar();
    };
    [min, max].forEach((i) => i.addEventListener('input', dariKolom));
    kotak.querySelectorAll('[data-harga-cepat]').forEach((b) =>
        b.addEventListener('click', () => {
            min.value = '';
            max.value = b.dataset.hargaCepat;
            kabari(max);
            max.dispatchEvent(new Event('change', { bubbles: true }));
        }),
    );
    dariKolom();
});

// Tombol kirim menandai sedang memuat dan mencegah klik ganda.
document.querySelectorAll('form[data-sibuk]').forEach((form) => {
    form.addEventListener('submit', () => {
        document.querySelectorAll(`button[form="${form.id}"], #${form.id} button:not([type="button"])`).forEach((b) => {
            b.dataset.asli = b.innerHTML;
            b.textContent = form.dataset.sibuk;
            b.disabled = true;
        });
    });
});
// Kembali lewat tombol Back memulihkan halaman dari cache, jadi tombolnya dihidupkan lagi.
window.addEventListener('pageshow', (e) => {
    if (!e.persisted) return;
    document.querySelectorAll('button[data-asli]').forEach((b) => {
        b.innerHTML = b.dataset.asli;
        b.disabled = false;
    });
});

// Galeri foto: geser dengan jari atau pakai tombol.
document.querySelectorAll('[data-galeri]').forEach((bungkus) => {
    const jalur = bungkus.querySelector('.galeri');
    const [mundur, maju] = bungkus.querySelectorAll('[data-galeri-geser]');
    const posisi = bungkus.querySelector('[data-galeri-posisi]');
    const total = jalur.children.length;
    const lebar = () => jalur.children[0].offsetWidth + 8;
    const segarkan = () => {
        const habis = jalur.scrollLeft >= jalur.scrollWidth - jalur.clientWidth - 4;
        const ke = habis ? total : Math.round(jalur.scrollLeft / lebar()) + 1;
        bungkus.querySelector('[data-galeri-tombol]').hidden = jalur.scrollWidth <= jalur.clientWidth + 4;
        posisi.textContent = `Foto ${ke} dari ${total}`;
        mundur.disabled = jalur.scrollLeft < 4;
        maju.disabled = habis;
    };
    const geser = (arah) => jalur.scrollBy({ left: arah * lebar(), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    mundur.addEventListener('click', () => geser(-1));
    maju.addEventListener('click', () => geser(1));
    jalur.addEventListener('scroll', segarkan, { passive: true });
    new ResizeObserver(segarkan).observe(jalur);
});

// Baris kategori: tombol panah hanya muncul di sisi yang masih ada isinya.
document.querySelectorAll('[data-geser]').forEach((kotak) => {
    const jalur = kotak.querySelector('.gulir-x');
    const tombol = [...kotak.querySelectorAll('[data-geser-ke]')];
    const segarkan = () => {
        const sisa = jalur.scrollWidth - jalur.clientWidth - jalur.scrollLeft;
        const [kiri, kanan] = [jalur.scrollLeft > 4, sisa > 4];
        const fokus = tombol.indexOf(document.activeElement);
        tombol[0].hidden = !kiri;
        tombol[1].hidden = !kanan;
        if (fokus >= 0 && tombol[fokus].hidden) tombol[1 - fokus].focus();
    };
    tombol.forEach((b) =>
        b.addEventListener('click', () =>
            jalur.scrollBy({ left: b.dataset.geserKe * jalur.clientWidth * 0.7, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }),
        ),
    );
    jalur.addEventListener('scroll', segarkan, { passive: true });
    new ResizeObserver(segarkan).observe(jalur);
});

// Loncat kategori: tandai kategori yang sedang dibaca dan geser barisnya mengikuti.
const loncat = document.querySelector('[data-loncat]');
if (loncat) {
    const tautan = new Map([...loncat.querySelectorAll('a')].map((a) => [a.hash.slice(1), a]));
    const pantau = new IntersectionObserver(
        (masuk) => {
            const kini = masuk.find((m) => m.isIntersecting);
            if (!kini) return;
            tautan.forEach((a, id) => {
                const aktif = id === kini.target.id;
                a.classList.toggle('chip-active', aktif);
                if (aktif) {
                    a.setAttribute('aria-current', 'true');
                    loncat.scrollTo({ left: a.offsetLeft - loncat.clientWidth / 3 });
                } else a.removeAttribute('aria-current');
            });
        },
        { rootMargin: '-15% 0px -70% 0px' },
    );
    tautan.forEach((_, id) => pantau.observe(document.getElementById(id)));
}

// Rute dimulai dari lokasi pengguna. Browser hanya memberi lokasi di https atau localhost,
// selain itu tautan biasa dibuka dan Google Maps yang menentukan titik awalnya.
document.addEventListener('click', (e) => {
    const a = e.target.closest('a[data-rute]');
    if (!a || !navigator.geolocation || !isSecureContext) return;
    e.preventDefault();
    if (a.ariaBusy === 'true') return;
    const teks = a.querySelector('span') ?? a;
    const asli = teks.textContent;
    a.ariaBusy = 'true';
    teks.textContent = 'Mencari lokasi...';
    const buka = (asal = '') => {
        a.ariaBusy = null;
        teks.textContent = asli;
        const tujuan = a.href + asal;
        // Tab baru bisa ditolak browser jika izin lokasinya lama dijawab.
        const tab = window.open(tujuan, '_blank');
        if (tab) tab.opener = null;
        else location.href = tujuan;
    };
    navigator.geolocation.getCurrentPosition(
        ({ coords: c }) => buka(`&origin=${c.latitude},${c.longitude}`),
        () => buka(),
        { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 },
    );
});

// Tutup pesan flash.
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-dismiss]');
    if (btn) btn.closest('[data-flash]')?.remove();
});

// Auto-submit (contoh: urutan hasil).
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-autosubmit]')) e.target.form?.requestSubmit();
});

// Dialog konfirmasi untuk aksi yang tidak bisa dibatalkan (FR-12.4).
const dialog = document.getElementById('dialog-konfirmasi');
let formTertunda = null;
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.dataset.confirm || form.dataset.terkonfirmasi) return;
    if (!dialog) {
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        return;
    }
    e.preventDefault();
    formTertunda = form;
    dialog.querySelector('[data-pesan]').textContent = form.dataset.confirm;
    const ok = dialog.querySelector('[data-ok]');
    ok.textContent = form.dataset.confirmLabel || 'Ya, lanjutkan';
    dialog.showModal();
});
dialog?.addEventListener('close', () => {
    if (dialog.returnValue === 'ok' && formTertunda) {
        formTertunda.dataset.terkonfirmasi = '1';
        formTertunda.requestSubmit();
    }
    formTertunda = null;
});

// Jam buka: centang "Tutup" menonaktifkan input jam; salin jam Senin ke semua hari.
function sinkronJam(row) {
    const tutup = row.querySelector('[data-jam-tutup]');
    row.querySelectorAll('input[type="time"]').forEach((i) => {
        i.disabled = tutup.checked;
    });
}
document.querySelectorAll('[data-jam-row]').forEach((row) => {
    sinkronJam(row);
    row.querySelector('[data-jam-tutup]')?.addEventListener('change', () => sinkronJam(row));
});
document.querySelector('[data-salin-jam]')?.addEventListener('click', () => {
    const rows = [...document.querySelectorAll('[data-jam-row]')];
    const [first, ...rest] = rows;
    const [b, t] = first.querySelectorAll('input[type="time"]');
    const tutup = first.querySelector('[data-jam-tutup]').checked;
    rest.forEach((row) => {
        const [rb, rt] = row.querySelectorAll('input[type="time"]');
        rb.value = b.value;
        rt.value = t.value;
        row.querySelector('[data-jam-tutup]').checked = tutup;
        sinkronJam(row);
    });
    first.closest('form')?.dispatchEvent(new Event('input', { bubbles: true }));
});

// Simpan isian form panjang di perangkat agar tidak hilang saat sesi habis.
document.querySelectorAll('form[data-autosave]').forEach((form) => {
    const key = 'jajanyuk:' + form.dataset.autosave;
    const lewati = (el) => !el.name || ['_token', '_method'].includes(el.name) || ['password', 'file', 'submit', 'hidden'].includes(el.type);
    const banner = form.querySelector('[data-autosave-banner]');

    const simpan = () => {
        const data = {};
        [...form.elements].forEach((el) => {
            if (lewati(el)) return;
            data[el.name] = el.type === 'checkbox' ? el.checked : el.value;
        });
        localStorage.setItem(key, JSON.stringify({ t: Date.now(), data }));
    };

    const tersimpan = JSON.parse(localStorage.getItem(key) || 'null');
    if (tersimpan && form.dataset.hasOld !== '1' && Date.now() - tersimpan.t < 7 * 864e5) {
        let berubah = false;
        [...form.elements].forEach((el) => {
            if (lewati(el) || !(el.name in tersimpan.data)) return;
            const v = tersimpan.data[el.name];
            if (el.type === 'checkbox') {
                if (el.checked !== v) berubah = true;
                el.checked = v;
            } else if (el.value !== v) {
                berubah = true;
                el.value = v;
            }
        });
        document.querySelectorAll('[data-jam-row]').forEach(sinkronJam);
        if (berubah && banner) banner.classList.remove('hidden');
    }

    banner?.querySelector('[data-buang]')?.addEventListener('click', () => {
        localStorage.removeItem(key);
        window.location.reload();
    });

    form.addEventListener('input', simpan);
    form.addEventListener('change', simpan);
    form.addEventListener('submit', () => localStorage.removeItem(key));
});

// Unggah foto: pratinjau, progres per file, galat per file (FR-07.3).
document.querySelectorAll('[data-upload]').forEach((box) => {
    box.dataset.js = '1';
    const input = box.querySelector('input[type="file"]');
    const list = box.querySelector('[data-upload-list]');
    const url = box.dataset.upload;
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const maks = 2 * 1024 * 1024;

    input.addEventListener('change', async () => {
        const files = [...input.files];
        if (!files.length) return;
        list.classList.remove('hidden');
        let sukses = 0;

        for (const file of files) {
            const row = document.createElement('li');
            row.className = 'flex items-center gap-3 rounded-xl border border-line bg-white p-2.5';
            const isImg = /^image\/(jpeg|png)$/.test(file.type);
            row.innerHTML = `
                <div class="size-12 shrink-0 overflow-hidden rounded-lg bg-cream-deep">${isImg ? `<img class="img-cover" src="${URL.createObjectURL(file)}" alt="">` : ''}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium"></p>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-cream-deep"><div data-bar class="h-full w-0 rounded-full bg-primary transition-all"></div></div>
                    <p data-status class="mt-1 text-xs text-muted">Menyiapkan...</p>
                </div>`;
            row.querySelector('p').textContent = file.name;
            list.appendChild(row);
            const status = row.querySelector('[data-status]');
            const bar = row.querySelector('[data-bar]');
            const gagal = (pesan) => {
                status.textContent = pesan;
                status.className = 'mt-1 text-xs text-danger';
                bar.classList.replace('bg-primary', 'bg-danger');
                bar.style.width = '100%';
            };

            if (!isImg) {
                gagal('Format harus JPG atau PNG.');
                continue;
            }
            if (file.size > maks) {
                gagal('Ukuran melebihi 2 MB.');
                continue;
            }

            const ok = await new Promise((resolve) => {
                const fd = new FormData();
                fd.append('foto', file);
                fd.append('jenis', box.dataset.jenis);
                const xhr = new XMLHttpRequest();
                xhr.open('POST', url);
                xhr.setRequestHeader('X-CSRF-TOKEN', token);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.upload.onprogress = (ev) => {
                    if (ev.lengthComputable) {
                        const p = Math.round((ev.loaded / ev.total) * 100);
                        bar.style.width = p + '%';
                        status.textContent = `Mengunggah ${p}%`;
                    }
                };
                xhr.onload = () => {
                    let res = {};
                    try {
                        res = JSON.parse(xhr.responseText);
                    } catch {}
                    if (xhr.status === 200 && res.disimpan) {
                        status.textContent = 'Berhasil diunggah';
                        status.className = 'mt-1 text-xs text-success';
                        bar.classList.replace('bg-primary', 'bg-success');
                        resolve(true);
                    } else {
                        const pesan = (res.galat && res.galat[0]) || res.message || 'Gagal diunggah. Coba lagi.';
                        gagal(xhr.status === 419 ? 'Sesi habis. Muat ulang halaman lalu coba lagi.' : pesan.replace(file.name + ': ', ''));
                        resolve(false);
                    }
                };
                xhr.onerror = () => {
                    gagal('Koneksi terputus. Periksa internet lalu coba lagi.');
                    resolve(false);
                };
                xhr.send(fd);
            });
            if (ok) sukses++;
        }

        input.value = '';
        if (sukses) {
            const note = document.createElement('li');
            note.className = 'text-xs text-muted';
            note.textContent = 'Memuat ulang galeri...';
            list.appendChild(note);
            setTimeout(() => {
                window.location.hash = 'foto';
                window.location.reload();
            }, 900);
        }
    });
});

// Peta (Leaflet) dimuat hanya di halaman yang memakainya.
if (document.querySelector('[data-peta]')) {
    import('./peta.js');
}

// Beranda: filter langsung berlaku tanpa memuat ulang halaman. Tanpa JavaScript, tombol Terapkan tetap bekerja.
if (document.getElementById('form-cari')) {
    import('./beranda.js');
}

if (document.querySelector('.panggung')) {
    import('./sambutan.js');
}

// Hanya di halaman publik. Form dan panel admin dibiarkan tenang.
if (document.querySelector('[data-gelembung]') && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    import('./gelembung.js');
}
