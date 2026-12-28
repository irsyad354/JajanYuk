import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const UBIN = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const ATRIBUSI =
    '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';

const esc = (s) =>
    String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
const fmtJarak = (km) => (km < 1 ? Math.round((km * 1000) / 10) * 10 + ' m' : km.toFixed(1).replace('.', ',') + ' km');

function jarakKm(lat1, lng1, lat2, lng2) {
    const r = 6371;
    const rad = (d) => (d * Math.PI) / 180;
    const a =
        Math.sin(rad(lat2 - lat1) / 2) ** 2 +
        Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
    return r * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function pin(isi, kelas = '') {
    return L.divIcon({
        className: 'peta-pin-wrap',
        html: `<span class="peta-pin ${kelas}">${isi}</span>`,
        iconSize: [52, 64],
        iconAnchor: [26, 64],
        popupAnchor: [0, -66],
    });
}

const pinTempat = (t) => pin(`<img src="${esc(t.foto)}" alt="" width="44" height="44">`, `warna-${t.warna} ${t.buka === false ? 'peta-pin-tutup' : ''}`);

function popupHtml(t) {
    const harga =
        t.hargaMin == null ? '' : t.hargaMin === t.hargaMax ? rupiah(t.hargaMin) : `${rupiah(t.hargaMin)} sampai ${rupiah(t.hargaMax)}`;
    const status =
        t.buka === true
            ? '<span class="peta-status peta-buka">Buka sekarang</span>'
            : t.buka === false
              ? '<span class="peta-status peta-tutup">Tutup</span>'
              : '';
    return `<div class="peta-kartu">
        <div class="peta-isi">
            <p class="peta-nama">${esc(t.nama)}</p>
            <p class="peta-meta">${status}<span>${fmtJarak(t.jarak)} dari UMS</span></p>
            ${harga ? `<p class="peta-harga">${esc(harga)}</p>` : ''}
            <div class="peta-aksi">
                <a class="peta-tombol peta-utama" href="${esc(t.url)}">Lihat detail</a>
                ${t.rute ? `<a class="peta-tombol" href="${esc(t.rute)}" target="_blank" rel="noopener" data-rute>Rute</a>` : ''}
            </div>
        </div>
    </div>`;
}

function dasar(el, cfg, opsi = {}) {
    const k = cfg.kampus;
    const map = L.map(el, { zoomControl: true, attributionControl: true, ...opsi }).setView([k.lat, k.lng], 15);
    const ubin = L.tileLayer(UBIN, { attribution: ATRIBUSI, maxZoom: 19 }).addTo(map);

    // Memuat dan gagal selalu diberi tahu dengan kalimat. Pin tetap bisa dipakai tanpa gambar jalan.
    const pesan = document.createElement('p');
    pesan.className = 'peta-pesan';
    pesan.setAttribute('role', 'status');
    pesan.textContent = 'Memuat peta...';
    el.append(pesan);
    let adaUbin = false;
    ubin.on('tileload', () => {
        adaUbin = true;
        pesan.remove();
    });
    ubin.on('tileerror', () => {
        if (!adaUbin) pesan.textContent = 'Gambar jalan belum bisa dimuat. Periksa internet. Pin tetap bisa dipakai.';
    });
    // Wadah yang tadinya tersembunyi (panel filter di ponsel) berukuran nol, jadi ukur ulang saat tampil.
    new ResizeObserver(() => map.invalidateSize()).observe(el);

    const lingkaran = L.circle([k.lat, k.lng], {
        radius: k.radius * 1000,
        color: '#1a1714',
        weight: 1.5,
        dashArray: '6 6',
        fillColor: '#1a1714',
        fillOpacity: 0.05,
        interactive: false,
    }).addTo(map);

    L.marker([k.lat, k.lng], { icon: pin('UMS', 'peta-pin-kampus'), title: k.nama, zIndexOffset: 500 })
        .bindTooltip(`<strong>${esc(k.nama)}</strong><br>Pusat radius ${k.radius} km`, { direction: 'top', offset: [0, -62] })
        .addTo(map);

    return { map, lingkaran, k };
}

// Beranda: semua hasil pencarian jadi pin. Kartu dan pin saling menyorot.
function initBeranda(el, cfg) {
    const { map, k } = dasar(el, cfg, { scrollWheelZoom: true });
    const lapis = L.layerGroup().addTo(map);
    let pinPer = new Map();
    const tenang = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

    let kumpulan = [];
    const JARAK_TUMPUK = 56;

    // Pin yang bertumpuk diganti satu pin berisi jumlahnya. Pada zoom terdekat semua tampil sendiri.
    const susun = () => {
        const kelompok = [];
        for (const [slug, m] of pinPer) {
            const p = map.project(m.getLatLng(), map.getZoom());
            const k = map.getZoom() < 18 && kelompok.find((g) => g.p.distanceTo(p) < JARAK_TUMPUK);
            if (k) k.isi.push([slug, m]);
            else kelompok.push({ p, isi: [[slug, m]] });
        }
        kumpulan.forEach((g) => g.pin.remove());
        kumpulan = [];
        for (const g of kelompok) {
            if (g.isi.length === 1) {
                g.isi[0][1].addTo(lapis);
                continue;
            }
            g.isi.forEach(([, m]) => m.remove());
            const batas = L.latLngBounds(g.isi.map(([, m]) => m.getLatLng()));
            const nama = `${g.isi.length} tempat berdekatan: ${g.isi.map(([, m]) => m.options.title).join(', ')}`;
            const kumpul = L.marker(batas.getCenter(), { icon: pin(g.isi.length, 'peta-pin-kumpul'), title: nama, alt: nama, riseOnHover: true })
                .on('click', () => map.fitBounds(batas, { padding: [90, 90], maxZoom: 18, animate: !tenang() }))
                .addTo(lapis);
            kumpulan.push({ pin: kumpul, slug: g.isi.map(([s]) => s) });
        }
    };
    map.on('zoomend', susun);

    const isi = (tempat, awal = false) => {
        lapis.clearLayers();
        kumpulan = [];
        pinPer = new Map(
            tempat.map((t) => [
                t.slug,
                L.marker([t.lat, t.lng], { icon: pinTempat(t), title: t.nama, alt: t.nama, riseOnHover: true })
                    .bindPopup(popupHtml(t), { className: 'peta-popup', minWidth: 230, maxWidth: 230, autoPanPaddingTopLeft: [12, 140] }),
            ]),
        );
        // Saat pertama dibuka cukup sampai warung-warung terdekat, supaya satu tempat yang jauh tidak mengecilkan peta.
        const dekat = [...tempat].sort((a, b) => a.jarak - b.jarak);
        const titik = (awal && dekat.length > 5 ? dekat.slice(0, Math.ceil(dekat.length * 0.7)) : dekat).map((t) => [t.lat, t.lng]);
        if (titik.length) map.fitBounds(L.latLngBounds([...titik, [k.lat, k.lng]]), { paddingTopLeft: [40, 130], paddingBottomRight: [40, 60], maxZoom: 16, animate: false });
        susun();
    };
    isi(cfg.tempat, !location.search);
    el._map = map;
    el._isi = isi;

    const fokus = (slug) => {
        const m = pinPer.get(slug);
        if (!m) return;
        // Pin diletakkan sedikit di bawah tengah supaya popup tidak tertutup kolom pencarian.
        for (let zoom = Math.max(map.getZoom(), 16); ; zoom++) {
            const tengah = map.unproject(map.project(m.getLatLng(), zoom).subtract([0, 90]), zoom);
            map.setView(tengah, zoom, { animate: false });
            if (zoom >= 18 || lapis.hasLayer(m)) break;
        }
        m.openPopup();
    };
    if (cfg.fokus) fokus(cfg.fokus);

    const sorot = (e, nyala) => {
        const slug = e.target.closest?.('[data-kartu]')?.dataset.kartu;
        const m = kumpulan.find((g) => g.slug.includes(slug))?.pin ?? pinPer.get(slug);
        m?._icon?.querySelector('.peta-pin').classList.toggle('peta-pin-aktif', nyala);
        m?.setZIndexOffset(nyala ? 1000 : 0);
    };
    const daftar = document.getElementById('konten');
    daftar.addEventListener('mouseover', (e) => sorot(e, true));
    daftar.addEventListener('mouseout', (e) => sorot(e, false));
    daftar.addEventListener('focusin', (e) => sorot(e, true));
    daftar.addEventListener('focusout', (e) => sorot(e, false));
    daftar.addEventListener('click', (e) => {
        const b = e.target.closest('[data-lihat-peta]');
        if (!b) return;
        if (matchMedia('(max-width: 1023px)').matches) scrollTo({ top: 0, behavior: tenang() ? 'auto' : 'smooth' });
        fokus(b.dataset.lihatPeta);
    });

    // Lokasi saya.
    const tombol = document.querySelector('[data-peta-lokasi]');
    const teks = tombol.querySelector('span');
    let saya = null;
    tombol.addEventListener('click', () => {
        if (!navigator.geolocation) return (teks.textContent = 'Tidak didukung');
        teks.textContent = 'Mencari...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const ll = [pos.coords.latitude, pos.coords.longitude];
                saya?.remove();
                saya = L.circleMarker(ll, { radius: 9, color: '#fff', weight: 3, fillColor: '#0b5fd0', fillOpacity: 1 }).bindTooltip('Kamu di sini').addTo(map);
                map.setView(ll, 16, { animate: !tenang() });
                teks.textContent = 'Lokasi saya';
            },
            () => (teks.textContent = 'Izin lokasi ditolak'),
            { enableHighAccuracy: true, timeout: 10000 },
        );
    });
}

function initMini(el, cfg) {
    const { map, lingkaran } = dasar(el, cfg, {
        scrollWheelZoom: true,
    });
    const t = cfg.tempat[0];
    const m = L.marker([t.lat, t.lng], { icon: pinTempat(t), title: t.nama })
        .bindPopup(popupHtml(t), { className: 'peta-popup', minWidth: 260, maxWidth: 260 })
        .addTo(map);
    m._icon?.querySelector('.peta-pin')?.classList.add('peta-pin-aktif');
    map.fitBounds(L.latLngBounds([[t.lat, t.lng], [cfg.kampus.lat, cfg.kampus.lng]]), {
        paddingTopLeft: [60, 90],
        paddingBottomRight: [50, 30],
        maxZoom: 17,
    });
    el._map = map;
    void lingkaran;
}

function initPemilih(el, cfg) {
    const lat = document.querySelector(cfg.picker.lat);
    const lng = document.querySelector(cfg.picker.lng);
    const info = document.querySelector(cfg.picker.info);
    const { map, k } = dasar(el, cfg, { scrollWheelZoom: false });
    const bisaUbah = !lat.disabled;
    let marker = null;

    const valid = () => {
        const a = parseFloat(lat.value);
        const b = parseFloat(lng.value);
        return Number.isFinite(a) && Number.isFinite(b) && Math.abs(a) <= 90 && Math.abs(b) <= 180 ? [a, b] : null;
    };

    const ringkas = () => {
        const p = valid();
        if (!p) {
            info.textContent = 'Belum ada titik. Klik peta untuk menaruh pin.';
            info.className = 'hint';
            return;
        }
        const km = jarakKm(k.lat, k.lng, p[0], p[1]);
        const luar = km > k.radius;
        info.textContent = `${fmtJarak(km)} dari ${k.nama}${luar ? `. Di luar radius ${k.radius} km, admin akan menilai.` : '.'}`;
        info.className = 'mt-1.5 text-xs font-semibold ' + (luar ? 'text-danger' : 'text-success');
    };

    const taruh = (ll, geser = true) => {
        if (!marker) {
            marker = L.marker(ll, { icon: pin(`<img src="/images/piring/nasi.svg" alt="" width="44" height="44">`, 'warna-0'), draggable: bisaUbah, title: 'Titik lokasi tempat', alt: 'Titik lokasi tempat' }).addTo(map);
            marker.on('dragend', () => isi(marker.getLatLng()));
        } else marker.setLatLng(ll);
        if (geser) map.panTo(ll);
    };

    const isi = (ll) => {
        lat.value = ll.lat.toFixed(7);
        lng.value = ll.lng.toFixed(7);
        [lat, lng].forEach((i) => i.dispatchEvent(new Event('input', { bubbles: true })));
        ringkas();
    };

    const awal = valid();
    if (awal) {
        taruh(awal, false);
        map.setView(awal, 17);
    }
    ringkas();

    if (bisaUbah) {
        map.on('click', (e) => {
            taruh(e.latlng, false);
            isi(e.latlng);
        });
        // Tempel "lat, lng" dari Google Maps ke kolom latitude.
        lat.addEventListener('input', () => {
            const bagian = lat.value.split(/[,\s]+/).filter(Boolean);
            if (bagian.length === 2 && !Number.isNaN(parseFloat(bagian[1]))) {
                lat.value = parseFloat(bagian[0]).toFixed(7);
                lng.value = parseFloat(bagian[1]).toFixed(7);
            }
        });
        [lat, lng].forEach((i) =>
            i.addEventListener('change', () => {
                const p = valid();
                if (p) {
                    taruh(p);
                    map.setView(p, Math.max(map.getZoom(), 16));
                }
                ringkas();
            }),
        );
    }
    el._map = map;
}

document.querySelectorAll('[data-peta]').forEach((el) => {
    const cfg = JSON.parse(el.dataset.peta);
    if (cfg.mode === 'beranda') initBeranda(el, cfg);
    else if (cfg.mode === 'mini') initMini(el, cfg);
    else if (cfg.mode === 'picker') initPemilih(el, cfg);
});
