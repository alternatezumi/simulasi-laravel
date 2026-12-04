/**
 * Halaman Detail Titik Parkir & Mini Map Lokasi
 * Mendukung data dari Laravel Controller (window.DETAIL_TITIK_DATA)
 * atau fallback dataset default berdasarkan id titik parkir.
 */

(function () {
    'use strict';

    const detailPage = document.getElementById('detailTitikPage');
    if (!detailPage) return;

    const titikIdAttr = detailPage.getAttribute('data-titik-id') || '1';
    const dataset = Array.isArray(window.PKU_DEFAULT_DATASET) ? window.PKU_DEFAULT_DATASET : [];

    let titik = window.DETAIL_TITIK_DATA;
    if (!titik && dataset.length > 0) {
        titik = dataset.find(item => String(item.id) === String(titikIdAttr)) || dataset[0];
    }

    if (!titik) return;

    const statusMeta = typeof window.getStatusMeta === 'function'
        ? window.getStatusMeta(titik.status_peta)
        : { label: titik.status_peta, badgeClass: 'status-hijau', markerClass: 'marker-hijau' };

    const setText = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.textContent = value ?? '-';
    };

    const formatRupiah = (angka) => {
        if (angka === null || angka === undefined || Number(angka) === 0) {
            return 'Gratis / Dilarang';
        }
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    };

    setText('detailIdBadge', `ID #${titik.id}`);
    setText('detailNamaTitik', titik.nama_titik);
    setText('detailKecamatan', titik.kecamatan);
    setText('detailJam', titik.jam_operasional || '-');
    setText('detailJenisKendaraan', titik.jenis_kendaraan || '-');
    setText('detailKapasitas', titik.kapasitas > 0 ? `${titik.kapasitas} Kendaraan` : 'Tidak Tersedia');
    setText('detailTarifRetribusi', formatRupiah(titik.tarif_retribusi));
    setText('detailJamZona', (titik.jam_mulai && titik.jam_selesai) ? `${titik.jam_mulai} - ${titik.jam_selesai}` : (titik.jam_operasional || '-'));
    setText('detailKorwil', titik.nama_korwil ? `${titik.nama_korwil} (${titik.kawasan || '-'})` : '-');
    setText('detailStatusIzin', titik.status_izin || 'Belum Terverifikasi');
    setText('detailInfoIzin', `Masa berlaku izin: ${titik.masa_berlaku || '-'} | Diverifikasi pada: ${titik.verified_at || '-'}`);
    setText('detailKoordinat', `${titik.latitude}, ${titik.longitude}`);

    const statusZonaEl = document.getElementById('detailStatusZona');
    if (statusZonaEl) {
        const sz = String(titik.status_zona || 'diizinkan').toLowerCase();
        statusZonaEl.textContent = sz === 'diizinkan' ? 'Zona Diizinkan' : 'Zona Dilarang';
    }

    const alamatEl = document.querySelector('#detailAlamat span');
    if (alamatEl) {
        alamatEl.textContent = `${titik.nama_ruas || '-'}, Kec. ${titik.kecamatan || '-'}, Kota Pekanbaru`;
    }

    const statusBadge = document.getElementById('detailStatusBadge');
    if (statusBadge) {
        statusBadge.textContent = statusMeta.label;
        statusBadge.className = `status-pill ${statusMeta.badgeClass}`;
    }

    const btnGoogleMaps = document.getElementById('btnGoogleMaps');
    if (btnGoogleMaps && titik.latitude && titik.longitude) {
        btnGoogleMaps.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(titik.latitude + ',' + titik.longitude)}`;
    }

    // Render foto titik parkir jika ada
    const fotoWrapper = document.getElementById('detailFotoWrapper');
    if (fotoWrapper && titik.foto_titik) {
        fotoWrapper.innerHTML = `<img src="${titik.foto_titik}" alt="Foto ${titik.nama_titik}" style="width:100%; max-height:280px; object-fit:cover; border-radius:12px;">`;
    }

    // Inisialisasi Mini Map Leaflet
    const miniMapEl = document.getElementById('miniMapLapak');
    if (miniMapEl && typeof L !== 'undefined' && titik.latitude && titik.longitude) {
        const lat = parseFloat(titik.latitude);
        const lng = parseFloat(titik.longitude);

        const miniMap = L.map('miniMapLapak', {
            center: [lat, lng],
            zoom: 16,
            scrollWheelZoom: false
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(miniMap);

        const markerIcon = L.divIcon({
            className: 'pku-custom-div-icon',
            html: `<div class="pku-marker-pin ${statusMeta.markerClass}"></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 28]
        });

        L.marker([lat, lng], { icon: markerIcon })
            .addTo(miniMap)
            .bindPopup(`<strong>${titik.nama_titik}</strong><br>${titik.nama_ruas}`)
            .openPopup();
    }
})();