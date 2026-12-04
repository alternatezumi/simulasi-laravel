@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

    .pt-shell,
    .pt-shell *,
    .pt-shell *::before,
    .pt-shell *::after {
        box-sizing: border-box;
    }

    .pt-shell {
        width: 100%;
        min-height: calc(100vh - 110px);
        padding: 1.75rem;
        border-radius: 1rem;
        background:
            radial-gradient(circle at 8% 8%, rgba(6, 182, 212, 0.11), transparent 34%),
            radial-gradient(circle at 92% 90%, rgba(99, 102, 241, 0.13), transparent 36%),
            #090d16;
        color: #f1f5f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .pt-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .pt-page-title {
        margin: 0 0 0.25rem 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        background: linear-gradient(90deg, #22d3ee, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .pt-page-desc {
        margin: 0;
        color: rgba(226, 232, 240, 0.65);
        font-size: 0.87rem;
    }

    .pt-chip-cyan {
        display: inline-flex;
        align-items: center;
        padding: 0.42rem 0.9rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        background: rgba(6, 182, 212, 0.12);
        color: #67e8f9;
        border: 1px solid rgba(6, 182, 212, 0.35);
    }

    .pt-alert {
        padding: 0.8rem 1rem;
        border-radius: 0.75rem;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
    }

    .pt-alert-success {
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #6ee7b7;
    }

    .pt-alert-error {
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    .pt-alert-error ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .pt-layout-2col {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        align-items: start;
    }

    .pt-right-stack {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .pt-card {
        background: rgba(17, 24, 39, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 1rem;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-card:hover {
        box-shadow: 0 14px 36px -14px rgba(6, 182, 212, 0.22);
    }

    .pt-card-accent::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #06b6d4, #6366f1);
    }

    .pt-card-title {
        margin: 0 0 1.15rem 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: #ffffff;
    }

    .pt-form-row-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .pt-field {
        margin-bottom: 1rem;
    }

    .pt-label {
        display: block;
        width: 100%;
        font-size: 0.8rem;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 0.4rem;
    }

    .pt-control,
    .pt-select {
        display: block;
        width: 100%;
        background: rgba(9, 13, 22, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.11);
        color: #f8fafc;
        border-radius: 0.68rem;
        font-size: 0.88rem;
        padding: 0.65rem 0.85rem;
        line-height: 1.4;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-control:focus,
    .pt-select:focus {
        border-color: rgba(6, 182, 212, 0.75);
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.18);
        outline: none;
    }

    .pt-select option {
        background: #0f172a;
        color: #f8fafc;
    }

    .pt-mono {
        font-family: 'JetBrains Mono', monospace;
    }

    .pt-helper {
        margin-top: 0.35rem;
        font-size: 0.75rem;
        color: rgba(148, 163, 184, 0.78);
    }

    .pt-btn-gradient {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        margin-top: 0.35rem;
        background: linear-gradient(135deg, #06b6d4 0%, #6366f1 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.92rem;
        border-radius: 0.72rem;
        padding: 0.78rem 1.3rem;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -6px rgba(6, 182, 212, 0.45), 0 4px 14px -4px rgba(99, 102, 241, 0.4);
    }

    .pt-map-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.45rem;
    }

    #ptMiniMap {
        width: 100%;
        height: 295px;
        border-radius: 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 1;
    }

    .pt-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .pt-table {
        width: 100%;
        border-collapse: collapse;
        color: #e2e8f0;
    }

    .pt-table thead th {
        text-align: left;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #94a3b8;
        font-weight: 600;
        padding: 0.75rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        white-space: nowrap;
    }

    .pt-table tbody td {
        padding: 0.8rem 0.75rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        vertical-align: middle;
        font-size: 0.84rem;
    }

    .pt-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pt-badge-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .pt-badge-pending {
        background: rgba(245, 158, 11, 0.14);
        color: #fcd34d;
        border: 1px solid rgba(245, 158, 11, 0.45);
        box-shadow: 0 0 12px -4px rgba(245, 158, 11, 0.5);
    }

    .pt-badge-approved {
        background: rgba(16, 185, 129, 0.14);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.45);
        box-shadow: 0 0 12px -4px rgba(16, 185, 129, 0.5);
    }

    .pt-badge-rejected {
        background: rgba(239, 68, 68, 0.14);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.45);
        box-shadow: 0 0 12px -4px rgba(239, 68, 68, 0.5);
    }

    @media (max-width: 992px) {
        .pt-layout-2col {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .pt-shell {
            padding: 1.1rem;
        }
        .pt-form-row-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pt-shell">
    <div class="pt-topbar">
        <div>
            <h2 class="pt-page-title">Pengajuan Titik Parkir</h2>
            <p class="pt-page-desc">
                ParkirTertib • Ajukan titik lokasi baru &amp; tandai koordinat pada peta Pekanbaru
            </p>
        </div>
        <span class="pt-chip-cyan">Tim Vectora • Modul Pendaftaran</span>
    </div>

    @if (session('success'))
        <div class="pt-alert pt-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="pt-alert pt-alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pt-layout-2col">
        {{-- KOLOM KIRI: FORM PENGAJUAN --}}
        <div class="pt-card pt-card-accent">
            <h5 class="pt-card-title">Form Pengajuan Lokasi</h5>

            <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="pt-field">
                    <label for="nama_titik" class="pt-label">Nama Titik Parkir</label>
                    <input
                        type="text"
                        id="nama_titik"
                        name="nama_titik"
                        value="{{ old('nama_titik') }}"
                        class="pt-control"
                        placeholder="Contoh: Parkir Depan Pustaka Wilayah"
                        required
                    >
                </div>

                <div class="pt-form-row-2">
                    <div class="pt-field">
                        <label for="zona_id" class="pt-label">Ruas Zona &amp; Kecamatan</label>
                        <select id="zona_id" name="zona_id" class="pt-select" required>
                            <option value="">-- Pilih Zona --</option>
                            @foreach ($zonas ?? [] as $z)
                                <option value="{{ $z->id }}" {{ (string) old('zona_id') === (string) $z->id ? 'selected' : '' }}>
                                    {{ $z->nama_ruas }} - {{ $z->kecamatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-field">
                        <label for="korwil_id" class="pt-label">Koordinator Wilayah (Opsional)</label>
                        <select id="korwil_id" name="korwil_id" class="pt-select">
                            <option value="">-- Pendaftaran Mandiri --</option>
                            @foreach ($korwils ?? [] as $k)
                                <option value="{{ $k->id }}" {{ (string) old('korwil_id') === (string) $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_korwil ?? $k->name ?? 'Korwil #' . $k->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-form-row-2">
                    <div class="pt-field">
                        <label for="jenis_kendaraan" class="pt-label">Jenis Kendaraan</label>
                        <select id="jenis_kendaraan" name="jenis_kendaraan" class="pt-select" required>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach (['Roda 2', 'Roda 4', 'Roda 2 & Roda 4'] as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_kendaraan') === $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-field">
                        <label for="kapasitas" class="pt-label">Kapasitas (Unit)</label>
                        <input
                            type="number"
                            id="kapasitas"
                            name="kapasitas"
                            min="1"
                            value="{{ old('kapasitas') }}"
                            class="pt-control pt-mono"
                            placeholder="Contoh: 25"
                            required
                        >
                    </div>
                </div>

                <div class="pt-field">
                    <label for="jam_operasional" class="pt-label">Jam Operasional</label>
                    <input
                        type="text"
                        id="jam_operasional"
                        name="jam_operasional"
                        value="{{ old('jam_operasional') }}"
                        class="pt-control"
                        placeholder="08:00 - 17:00"
                        required
                    >
                </div>

                <div class="pt-form-row-2">
                    <div class="pt-field">
                        <label for="latitude" class="pt-label">Latitude</label>
                        <input
                            type="text"
                            id="latitude"
                            name="latitude"
                            value="{{ old('latitude', '0.507100') }}"
                            class="pt-control pt-mono"
                            readonly
                            required
                        >
                    </div>
                    <div class="pt-field">
                        <label for="longitude" class="pt-label">Longitude</label>
                        <input
                            type="text"
                            id="longitude"
                            name="longitude"
                            value="{{ old('longitude', '101.447800') }}"
                            class="pt-control pt-mono"
                            readonly
                            required
                        >
                    </div>
                </div>

                <div class="pt-field">
                    <label for="foto_titik" class="pt-label">Foto Titik Lokasi</label>
                    <input
                        type="file"
                        id="foto_titik"
                        name="foto_titik"
                        accept="image/*"
                        class="pt-control"
                    >
                    <div class="pt-helper">Format JPG/PNG/WEBP. Pastikan area bahu jalan terlihat jelas.</div>
                </div>

                <button type="submit" class="pt-btn-gradient">
                    Kirim Pengajuan Titik Parkir
                </button>
            </form>
        </div>

        {{-- KOLOM KANAN: PETA MINI + RIWAYAT --}}
        <div class="pt-right-stack">
            <div class="pt-card pt-card-accent">
                <div class="pt-map-head">
                    <h5 class="pt-card-title" style="margin-bottom: 0;">Pilih Koordinat di Peta</h5>
                    <span class="pt-mono" id="ptCoordBadge" style="font-size: 0.8rem; color: #67e8f9;">
                        0.507100, 101.447800
                    </span>
                </div>
                <p style="margin: 0 0 0.9rem 0; font-size: 0.82rem; color: rgba(226, 232, 240, 0.62);">
                    Klik titik mana saja pada peta Pekanbaru atau geser marker untuk mengisi koordinat otomatis.
                </p>
                <div id="ptMiniMap"></div>
            </div>

            <div class="pt-card">
                <h5 class="pt-card-title">Riwayat Pengajuan Anda</h5>
                <div class="pt-table-wrap">
                    <table class="pt-table">
                        <thead>
                            <tr>
                                <th>Titik Parkir</th>
                                <th>Zona</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat ?? [] as $row)
                                @php
                                    $titikNama = $row->nama_titik ?? ($row->titikParkir->nama_titik ?? '-');
                                    $zonaNama = $row->zona->nama_ruas ?? ($row->titikParkir->zona->nama_ruas ?? '-');
                                    $statusVal = $row->perizinan->status
                                        ?? $row->status
                                        ?? match ($row->status_peta ?? '') {
                                            'hijau' => 'Approved',
                                            'merah' => 'Rejected',
                                            default => 'Pending',
                                        };
                                    $badgeClass = match ($statusVal) {
                                        'Approved' => 'pt-badge-approved',
                                        'Rejected' => 'pt-badge-rejected',
                                        default => 'pt-badge-pending',
                                    };
                                    $catatan = $row->perizinan->catatan ?? $row->catatan ?? null;
                                @endphp
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #ffffff;">{{ $titikNama }}</div>
                                        @if ($catatan && $statusVal === 'Rejected')
                                            <div style="color: #fda4af; font-size: 0.74rem; margin-top: 0.2rem;">
                                                Catatan: {{ $catatan }}
                                            </div>
                                        @endif
                                    </td>
                                    <td style="color: #cbd5e1;">{{ $zonaNama }}</td>
                                    <td>
                                        <span class="pt-badge-pill {{ $badgeClass }}">
                                            {{ $statusVal }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 1.5rem; color: rgba(148, 163, 184, 0.75);">
                                        Belum ada riwayat pengajuan titik parkir.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordBadge = document.getElementById('ptCoordBadge');

    const initialLat = parseFloat(latInput.value) || 0.5071;
    const initialLng = parseFloat(lngInput.value) || 101.4478;

    const map = L.map('ptMiniMap').setView([initialLat, initialLng], 13);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

    function syncCoordinates(lat, lng) {
        const fixedLat = Number(lat).toFixed(6);
        const fixedLng = Number(lng).toFixed(6);
        latInput.value = fixedLat;
        lngInput.value = fixedLng;
        coordBadge.textContent = fixedLat + ', ' + fixedLng;
    }

    syncCoordinates(initialLat, initialLng);

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        syncCoordinates(e.latlng.lat, e.latlng.lng);
    });

    marker.on('dragend', function () {
        const pos = marker.getLatLng();
        syncCoordinates(pos.lat, pos.lng);
    });

    setTimeout(function () {
        map.invalidateSize();
    }, 300);
});
</script>
@endsection