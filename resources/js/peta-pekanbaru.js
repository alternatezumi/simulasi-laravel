/**
 * Peta Publik Interaktif Titik Parkir Kota Pekanbaru (Leaflet.js + OpenStreetMap)
 * Terintegrasi dengan endpoint: GET /api/titik?kecamatan=...&zona_id=...&status_peta=...
 * Marker: Hijau / Kuning / Merah | Pop-up: Data publik tanpa identitas pribadi petugas/jukir.
 */

(function () {
    'use strict';

    // Dataset fallback (struktur identik dengan response JSON GET /api/titik)
    const DEFAULT_PEKANBARU_DATA = [
        {
            id: 1,
            zona_id: 1,
            nama_titik: 'Parkir Depan Pustaka Wilayah',
            jenis_kendaraan: 'Roda 2 & Roda 4',
            kapasitas: 80,
            latitude: 0.5071,
            longitude: 101.4478,
            jam_operasional: '08:00 - 17:00',
            status_peta: 'hijau',
            nama_ruas: 'Jl. Cut Nyak Dien',
            kecamatan: 'Sukajadi',
            status_zona: 'diizinkan',
            jam_mulai: '07:00',
            jam_selesai: '22:00',
            tarif_retribusi: 2000,
            nama_korwil: 'Korwil Pusat Kota',
            kawasan: 'Sukajadi - Pekanbaru Kota',
            status_izin: 'Approved',
            masa_berlaku: '2027-12-31',
            verified_at: '2026-11-15',
            foto_titik: null
        },
        {
            id: 2,
            zona_id: 2,
            nama_titik: 'Parkir RTH Kaca Mayang',
            jenis_kendaraan: 'Roda 2 & Roda 4',
            kapasitas: 110,
            latitude: 0.5142,
            longitude: 101.4481,
            jam_operasional: '06:00 - 22:00',
            status_peta: 'hijau',
            nama_ruas: 'Jl. Jend. Sudirman',
            kecamatan: 'Pekanbaru Kota',
            status_zona: 'diizinkan',
            jam_mulai: '06:00',
            jam_selesai: '22:00',
            tarif_retribusi: 2000,
            nama_korwil: 'Korwil Pusat Kota',
            kawasan: 'Pekanbaru Kota',
            status_izin: 'Approved',
            masa_berlaku: '2027-12-31',
            verified_at: '2026-11-20',
            foto_titik: null
        },
        {
            id: 3,
            zona_id: 3,
            nama_titik: 'Parkir Sisi Utara Pasar Bawah',
            jenis_kendaraan: 'Roda 2',
            kapasitas: 95,
            latitude: 0.5338,
            longitude: 101.4426,
            jam_operasional: '06:00 - 18:00',
            status_peta: 'kuning',
            nama_ruas: 'Jl. Saleh Abbas',
            kecamatan: 'Senapelan',
            status_zona: 'diizinkan',
            jam_mulai: '06:00',
            jam_selesai: '18:00',
            tarif_retribusi: 2000,
            nama_korwil: 'Korwil Senapelan',
            kawasan: 'Pasar Bawah & Senapelan',
            status_izin: 'Pending',
            masa_berlaku: null,
            verified_at: null,
            foto_titik: null
        },
        {
            id: 4,
            zona_id: 4,
            nama_titik: 'Bahu Jalan Simpang Empat SKA',
            jenis_kendaraan: 'Roda 2 & Roda 4',
            kapasitas: 0,
            latitude: 0.4995,
            longitude: 101.4184,
            jam_operasional: 'Larangan 24 Jam',
            status_peta: 'merah',
            nama_ruas: 'Jl. Tuanku Tambusai',
            kecamatan: 'Marpoyan Damai',
            status_zona: 'dilarang',
            jam_mulai: '00:00',
            jam_selesai: '23:59',
            tarif_retribusi: 0,
            nama_korwil: 'Korwil Marpoyan',
            kawasan: 'Simpang SKA',
            status_izin: 'Rejected',
            masa_berlaku: null,
            verified_at: '2026-12-01',
            foto_titik: null
        },
        {
            id: 5,
            zona_id: 5,
            nama_titik: 'Parkir Koridor Niaga Jl. Riau',
            jenis_kendaraan: 'Roda 2 & Roda 4',
            kapasitas: 90,
            latitude: 0.5316,
            longitude: 101.4257,
            jam_operasional: '08:00 - 21:30',
            status_peta: 'hijau',
            nama_ruas: 'Jl. Riau',
            kecamatan: 'Payung Sekaki',
            status_zona: 'diizinkan',
            jam_mulai: '07:00',
            jam_selesai: '22:00',
            tarif_retribusi: 2000,
            nama_korwil: 'Korwil Payung Sekaki',
            kawasan: 'Koridor Jl. Riau',
            status_izin: 'Approved',
            masa_berlaku: '2027-10-30',
            verified_at: '2026-11-10',
            foto_titik: null
        },
        {
            id: 6,
            zona_id: 6,
            nama_titik: 'Parkir Kawasan Kuliner Panam',
            jenis_kendaraan: 'Roda 2 & Roda 4',
            kapasitas: 75,
            latitude: 0.4648,
            longitude: 101.3849,
            jam_operasional: '15:00 - 23:00',
            status_peta: 'kuning',
            nama_ruas: 'Jl. HR. Soebrantas',
            kecamatan: 'Tuah Madani',
            status_zona: 'diizinkan',
            jam_mulai: '15:00',
            jam_selesai: '23:00',
            tarif_retribusi: 1000,
            nama_korwil: 'Korwil Panam',
            kawasan: 'Tuah Madani',
            status_izin: 'Pending',
            masa_berlaku: null,
            verified_at: null,
            foto_titik: null
        }
    ];

    window.PKU_DEFAULT_DATASET = DEFAULT_PEKANBARU_DATA;

    window.getStatusMeta = function (statusPeta) {
        const key = String(statusPeta || '').toLowerCase();
        if (key === 'hijau') {
            return { key: 'hijau', label: 'Hijau — Tertib & Resmi', shortLabel: 'Hijau', badgeClass: 'status-hijau', markerClass: 'marker-hijau' };
        }
        if (key === 'kuning') {
            return { key: 'kuning', label: 'Kuning — Perlu Pembinaan', shortLabel: 'Kuning', badgeClass: 'status-kuning', markerClass: 'marker-kuning' };
        }
        return { key: 'merah', label: 'Merah — Melanggar / Dilarang', shortLabel: 'Merah', badgeClass: 'status-merah', markerClass: 'marker-merah' };
    };

    const mapElement = document.getElementById('petaPekanbaru');
    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    const PEKANBARU_CENTER = [0.507068, 101.447779];
    const PEKANBARU_ZOOM = 12;

    const map = L.map('petaPekanbaru', {
        center: PEKANBARU_CENTER,
        zoom: PEKANBARU_ZOOM,
        scrollWheelZoom: true
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> kontributor | ParkirTertib Pekanbaru'
    }).addTo(map);

    const markerLayer = L.layerGroup().addTo(map);

    const filterKecamatan = document.getElementById('filterKecamatan');
    const filterZona = document.getElementById('filterZona');
    const filterStatus = document.getElementById('filterStatus');
    const quickSearch = document.getElementById('globalQuickSearch');
    const btnResetFilter = document.getElementById('btnResetFilter');
    const btnCenterPekanbaru = document.getElementById('btnCenterPekanbaru');

    const statTotal = document.getElementById('statTotal');
    const statHijau = document.getElementById('statHijau');
    const statKuning = document.getElementById('statKuning');
    const statMerah = document.getElementById('statMerah');
    const listResultCount = document.getElementById('listResultCount');
    const lapakCardsGrid = document.getElementById('lapakCardsGrid');

    let currentItems = [];

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getDetailUrl(item) {
        const base = window.TITIK_DETAIL_BASE_URL || '/peta/titik';
        return `${base}/${encodeURIComponent(item.id)}`;
    }

    function createCustomMarkerIcon(statusPeta) {
        const meta = window.getStatusMeta(statusPeta);
        return L.divIcon({
            className: 'pku-custom-div-icon',
            html: `<div class="pku-marker-pin ${meta.markerClass}"></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 28],
            popupAnchor: [0, -28]
        });
    }

    // Pop-up sesuai struktur JSON GET /api/titik (tanpa data pribadi jukir)
    function buildPopupHtml(item) {
        const meta = window.getStatusMeta(item.status_peta);
        const detailUrl = getDetailUrl(item);

        return `
            <div class="pku-popup-card">
                <div class="pku-popup-header">
                    <span class="pku-popup-code">#${escapeHtml(item.id)}</span>
                    <span class="status-pill ${meta.badgeClass}">${escapeHtml(meta.shortLabel)}</span>
                </div>
                <h4 class="pku-popup-title">${escapeHtml(item.nama_titik)}</h4>
                <div class="pku-popup-meta">
                    <span><i class="bi bi-signpost"></i> ${escapeHtml(item.nama_ruas)}</span>
                    <span><i class="bi bi-building"></i> Kec. ${escapeHtml(item.kecamatan)}</span>
                    <span><i class="bi bi-car-front"></i> ${escapeHtml(item.jenis_kendaraan)}</span>
                    <span><i class="bi bi-clock"></i> ${escapeHtml(item.jam_operasional)}</span>
                </div>
                <div class="pku-popup-privacy">
                    <i class="bi bi-shield-check"></i> Data publik resmi titik parkir
                </div>
                <a href="${detailUrl}" class="pku-popup-btn">
                    Lihat Detail Titik Parkir &rarr;
                </a>
            </div>
        `;
    }

    function updateStats(items) {
        const total = items.length;
        const hijau = items.filter(i => i.status_peta === 'hijau').length;
        const kuning = items.filter(i => i.status_peta === 'kuning').length;
        const merah = items.filter(i => i.status_peta === 'merah').length;

        if (statTotal) statTotal.textContent = total;
        if (statHijau) statHijau.textContent = hijau;
        if (statKuning) statKuning.textContent = kuning;
        if (statMerah) statMerah.textContent = merah;
        if (listResultCount) listResultCount.textContent = `${total} Lokasi`;
    }

    function renderDirectoryCards(items, markerLookup) {
        if (!lapakCardsGrid) return;

        if (items.length === 0) {
            lapakCardsGrid.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-search" style="font-size: 1.8rem;"></i>
                    <p>Tidak ada titik parkir yang sesuai dengan filter saat ini.</p>
                </div>
            `;
            return;
        }

        lapakCardsGrid.innerHTML = items.map(item => {
            const meta = window.getStatusMeta(item.status_peta);
            const detailUrl = getDetailUrl(item);
            return `
                <article class="lapak-card">
                    <div>
                        <div class="lapak-card-top">
                            <span class="pku-popup-code">#${escapeHtml(item.id)}</span>
                            <span class="status-pill ${meta.badgeClass}">${escapeHtml(meta.shortLabel)}</span>
                        </div>
                        <h3 class="lapak-card-title">${escapeHtml(item.nama_titik)}</h3>
                        <div class="lapak-card-meta">
                            <span><i class="bi bi-signpost"></i> ${escapeHtml(item.nama_ruas)}</span>
                            <span><i class="bi bi-building"></i> Kec. ${escapeHtml(item.kecamatan)} &bull; ${escapeHtml(item.jenis_kendaraan)}</span>
                            <span><i class="bi bi-clock"></i> ${escapeHtml(item.jam_operasional)}</span>
                        </div>
                    </div>
                    <div class="lapak-card-actions">
                        <button type="button" class="btn btn-outline-secondary btn-sm btn-focus-map" data-id="${escapeHtml(item.id)}">
                            <i class="bi bi-crosshair"></i> Fokus Peta
                        </button>
                        <a href="${detailUrl}" class="btn btn-primary btn-sm">
                            <i class="bi bi-info-circle"></i> Detail Titik
                        </a>
                    </div>
                </article>
            `;
        }).join('');

        lapakCardsGrid.querySelectorAll('.btn-focus-map').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const targetMarker = markerLookup[id];
                if (targetMarker) {
                    mapElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    map.setView(targetMarker.getLatLng(), 16, { animate: true });
                    targetMarker.openPopup();
                }
            });
        });
    }

    function renderMapAndList(items, shouldFitBounds) {
        const query = quickSearch ? quickSearch.value.trim().toLowerCase() : '';
        const filtered = !query
            ? items
            : items.filter(item => [
                item.id,
                item.nama_titik,
                item.nama_ruas,
                item.kecamatan,
                item.jenis_kendaraan
            ].some(val => String(val ?? '').toLowerCase().includes(query)));

        markerLayer.clearLayers();
        const markerLookup = {};
        const bounds = [];

        filtered.forEach(item => {
            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);
            if (Number.isNaN(lat) || Number.isNaN(lng)) return;

            const marker = L.marker([lat, lng], {
                icon: createCustomMarkerIcon(item.status_peta)
            }).bindPopup(buildPopupHtml(item), { maxWidth: 300 });

            marker.addTo(markerLayer);
            markerLookup[String(item.id)] = marker;
            bounds.push([lat, lng]);
        });

        updateStats(filtered);
        renderDirectoryCards(filtered, markerLookup);

        if (shouldFitBounds && bounds.length > 0) {
            map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
        }
    }

    function filterFallbackData(kec, zonaId, statusPeta) {
        const baseData = Array.isArray(window.PEKANBARU_MAP_DATA) && window.PEKANBARU_MAP_DATA.length > 0
            ? window.PEKANBARU_MAP_DATA
            : DEFAULT_PEKANBARU_DATA;

        return baseData.filter(item => {
            const matchKec = !kec || String(item.kecamatan).toLowerCase() === kec.toLowerCase();
            const matchZona = !zonaId || String(item.zona_id ?? '') === String(zonaId);
            const matchStatus = !statusPeta || String(item.status_peta).toLowerCase() === statusPeta.toLowerCase();
            return matchKec && matchZona && matchStatus;
        });
    }

    async function fetchAndRenderTitik() {
        const kec = filterKecamatan ? filterKecamatan.value.trim() : '';
        const zonaId = filterZona ? filterZona.value.trim() : '';
        const statusPeta = filterStatus ? filterStatus.value.trim() : '';
        const hasFilter = Boolean(kec || zonaId || statusPeta);

        const params = new URLSearchParams();
        if (kec) params.append('kecamatan', kec);
        if (zonaId) params.append('zona_id', zonaId);
        if (statusPeta) params.append('status_peta', statusPeta);

        const apiUrl = window.API_TITIK_URL || '/api/titik';
        const requestUrl = params.toString() ? `${apiUrl}?${params.toString()}` : apiUrl;

        try {
            const response = await fetch(requestUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            const json = await response.json();
            currentItems = Array.isArray(json.data) ? json.data : [];
        } catch (err) {
            // Fallback ke data lokal jika endpoint /api/titik belum aktif saat preview
            currentItems = filterFallbackData(kec, zonaId, statusPeta);
        }

        renderMapAndList(currentItems, hasFilter);
    }

    [filterKecamatan, filterZona, filterStatus].forEach(el => {
        if (el) el.addEventListener('change', fetchAndRenderTitik);
    });

    if (quickSearch) {
        quickSearch.addEventListener('input', function () {
            renderMapAndList(currentItems, Boolean(quickSearch.value.trim()));
        });
    }

    if (btnResetFilter) {
        btnResetFilter.addEventListener('click', function () {
            if (filterKecamatan) filterKecamatan.value = '';
            if (filterZona) filterZona.value = '';
            if (filterStatus) filterStatus.value = '';
            if (quickSearch) quickSearch.value = '';
            fetchAndRenderTitik().then(() => {
                map.setView(PEKANBARU_CENTER, PEKANBARU_ZOOM, { animate: true });
            });
        });
    }

    if (btnCenterPekanbaru) {
        btnCenterPekanbaru.addEventListener('click', function () {
            map.setView(PEKANBARU_CENTER, PEKANBARU_ZOOM, { animate: true });
        });
    }

    // Muat data awal dari GET /api/titik (atau fallback)
    fetchAndRenderTitik();
})();