@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

    .pt-shell {
        background:
            radial-gradient(circle at 8% 8%, rgba(6, 182, 212, 0.11), transparent 34%),
            radial-gradient(circle at 92% 90%, rgba(99, 102, 241, 0.13), transparent 36%),
            #090d16;
        color: #f1f5f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        border-radius: 1rem;
        padding: 1.5rem;
        min-height: calc(100vh - 96px);
    }

    .pt-page-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        background: linear-gradient(90deg, #22d3ee, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .pt-card {
        background: rgba(17, 24, 39, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-card:hover {
        box-shadow: 0 14px 36px -14px rgba(6, 182, 212, 0.22);
    }

    .pt-card-accent {
        position: relative;
        overflow: hidden;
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

    .pt-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 0.35rem;
    }

    .pt-control,
    .pt-select {
        background: rgba(9, 13, 22, 0.75) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
        border-radius: 0.68rem !important;
        font-size: 0.88rem !important;
        padding: 0.62rem 0.85rem !important;
    }

    .pt-control:focus,
    .pt-select:focus {
        border-color: rgba(6, 182, 212, 0.7) !important;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.16) !important;
    }

    .pt-select option {
        background: #0f172a;
        color: #f8fafc;
    }

    .pt-mono {
        font-family: 'JetBrains Mono', monospace !important;
    }

    .pt-btn-gradient {
        background: linear-gradient(135deg, #06b6d4 0%, #6366f1 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 0.72rem;
        padding: 0.72rem 1.3rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-btn-gradient:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -6px rgba(6, 182, 212, 0.45), 0 4px 14px -4px rgba(99, 102, 241, 0.4);
    }

    #ptMiniMap {
        width: 100%;
        height: 290px;
        border-radius: 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 1;
    }

    .pt-table {
        --bs-table-bg: transparent;
        --bs-table-color: #e2e8f0;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        margin-bottom: 0;
    }

    .pt-table thead th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #94a3b8;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 0.75rem;
    }

    .pt-table tbody td {
        padding: 0.75rem;
        vertical-align: middle;
        font-size: 0.84rem;
    }

    .pt-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.7rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 600;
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
</style>

<div class="pt-shell">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 pt-page-title mb-1">Pengajuan Titik Parkir</h2>
            <p class="mb-0" style="color: rgba(226, 232, 240, 0.65); font-size: 0.86rem;">
                ParkirTertib • Ajukan titik lokasi baru &amp; tandai koordinat pada peta Pekanbaru
            </p>
        </div>
        <span class="pt-badge-pill" style="background: rgba(6, 182, 212, 0.12); color: #67e8f9; border: 1px solid rgba(6, 182, 212, 0.35);">
            Tim Vectora • Modul Pendaftaran
        </span>
    </div>

    @if (session('success'))
        <div class="alert border-0 mb-4 py-2 px-3" style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.4) !important; color: #6ee7b7; border-radius: 0.75rem;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert border-0 mb-4 py-2 px-3" style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.4) !important; color: #fca5a5; border-radius: 0.75rem;">
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        {{-- KOLOM KIRI: FORM PENGAJUAN --}}
        <div class="col-lg-6">
            <div class="pt-card pt-card-accent p-4 h-100">
                <h5 class="fw-bold text-white mb-3">Form Pengajuan Lokasi</h5>

                <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_titik" class="form-label pt-label">Nama Titik Parkir</label>
                        <input
                            type="text"
                            id="nama_titik"
                            name="nama_titik"
                            value="{{ old('nama_titik') }}"
                            class="form-control pt-control @error('nama_titik') is-invalid @enderror"
                            placeholder="Contoh: Parkir Depan Pustaka Wilayah"
                            required
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="zona_id" class="form-label pt-label">Ruas Zona &amp; Kecamatan</label>
                            <select id="zona_id" name="zona_id" class="form-select pt-select @error('zona_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Zona --</option>
                                @foreach ($zonas ?? [] as $z)
                                    <option value="{{ $z->id }}" {{ (string) old('zona_id') === (string) $z->id ? 'selected' : '' }}>
                                        {{ $z->nama_ruas }} - {{ $z->kecamatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="korwil_id" class="form-label pt-label">Koordinator Wilayah (Opsional)</label>
                            <select id="korwil_id" name="korwil_id" class="form-select pt-select @error('korwil_id') is-invalid @enderror">
                                <option value="">-- Pendaftaran Mandiri --</option>
                                @foreach ($korwils ?? [] as $k)
                                    <option value="{{ $k->id }}" {{ (string) old('korwil_id') === (string) $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_korwil ?? $k->name ?? 'Korwil #' . $k->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jenis_kendaraan" class="form-label pt-label">Jenis Kendaraan</label>
                            <select id="jenis_kendaraan" name="jenis_kendaraan" class="form-select pt-select @error('jenis_kendaraan') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach (['Roda 2', 'Roda 4', 'Roda 2 & Roda 4'] as $jenis)
                                    <option value="{{ $jenis }}" {{ old('jenis_kendaraan') === $jenis ? 'selected' : '' }}>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="kapasitas" class="form-label pt-label">Kapasitas (Unit)</label>
                            <input
                                type="number"
                                id="kapasitas"
                                name="kapasitas"
                                min="1"
                                value="{{ old('kapasitas') }}"
                                class="form-control pt-control pt-mono @error('kapasitas') is-invalid @enderror"
                                placeholder="Contoh: 25"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jam_operasional" class="form-label pt-label">Jam Operasional</label>
                        <input
                            type="text"
                            id="jam_operasional"
                            name="jam_operasional"
                            value="{{ old('jam_operasional') }}"
                            class="form-control pt-control @error('jam_operasional') is-invalid @enderror"
                            placeholder="08:00 - 17:00"
                            required
                        >
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="latitude" class="form-label pt-label">Latitude</label>
                            <input
                                type="text"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude', '0.507100') }}"
                                class="form-control pt-control pt-mono @error('latitude') is-invalid @enderror"
                                readonly
                                required
                            >
                        </div>
                        <div class="col-md-6">
                            <label for="longitude" class="form-label pt-label">Longitude</label>
                            <input
                                type="text"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude', '101.447800') }}"
                                class="form-control pt-control pt-mono @error('longitude') is-invalid @enderror"
                                readonly
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="foto_titik" class="form-label pt-label">Foto Titik Lokasi</label>
                        <input
                            type="file"
                            id="foto_titik"
                            name="foto_titik"
                            accept="image/*"
                            class="form-control pt-control @error('foto_titik') is-invalid @enderror"
                        >
                        <div class="form-text" style="color: rgba(148, 163, 184, 0.75); font-size: 0.75rem;">
                            Format JPG/PNG/WEBP. Pastikan area bahu jalan terlihat jelas.
                        </div>
                    </div>

                    <button type="submit" class="btn pt-btn-gradient w-100">
                        Kirim Pengajuan Titik Parkir
                    </button>
                </form>
            </div>
        </div>

        {{-- KOLOM KANAN: PETA MINI + RIWAYAT --}}
        <div class="col-lg-6 d-flex flex-column gap-4">
            <div class="pt-card pt-card-accent p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold text-white mb-0">Pilih Koordinat di Peta</h5>
                    <span class="pt-mono small" id="ptCoordBadge" style="color: #67e8f9;">
                        0.507100, 101.447800
                    </span>
                </div>
                <p class="small mb-3" style="color: rgba(226, 232, 240, 0.62);">
                    Klik titik mana saja pada peta Pekanbaru atau geser marker untuk mengisi koordinat otomatis.
                </p>
                <div id="ptMiniMap"></div>
            </div>

            <div class="pt-card p-4 flex-grow-1">
                <h5 class="fw-bold text-white mb-3">Riwayat Pengajuan Anda</h5>
                <div class="table-responsive">
                    <table class="table table-dark pt-table align-middle">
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
                                        <div class="fw-semibold text-white">{{ $titikNama }}</div>
                                        @if ($catatan && $statusVal === 'Rejected')
                                            <div class="small mt-1" style="color: #fda4af; font-size: 0.74rem;">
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
                                    <td colspan="3" class="text-center py-4" style="color: rgba(148, 163, 184, 0.75);">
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
    }, 250);
});
</script>
@endsection