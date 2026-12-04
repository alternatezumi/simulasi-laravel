@extends('layouts.app')

@section('title', 'Peta Publik Parkir Tertib Pekanbaru')
@section('breadcrumb', 'Peta Publik')
@section('page_title', 'Peta Parkir Tertib Kota Pekanbaru')

@section('content')
<div class="peta-page">

    {{-- Ringkasan Statistik Real-Time (Otomatis ikut filter) --}}
    <section class="stats-grid" aria-label="Ringkasan Status Titik Parkir">
        <div class="stat-card stat-total">
            <div class="stat-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Titik Ditampilkan</span>
                <strong class="stat-value" id="statTotal">0</strong>
            </div>
        </div>
        <div class="stat-card stat-green">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Status Hijau (Tertib)</span>
                <strong class="stat-value" id="statHijau">0</strong>
            </div>
        </div>
        <div class="stat-card stat-yellow">
            <div class="stat-icon"><i class="bi bi-exclamation-circle-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Status Kuning (Pembinaan)</span>
                <strong class="stat-value" id="statKuning">0</strong>
            </div>
        </div>
        <div class="stat-card stat-red">
            <div class="stat-icon"><i class="bi bi-x-octagon-fill"></i></div>
            <div class="stat-info">
                <span class="stat-label">Status Merah (Melanggar)</span>
                <strong class="stat-value" id="statMerah">0</strong>
            </div>
        </div>
    </section>

    {{-- Panel Filter & Kontrol Peta (Sesuai parameter GET /api/titik) --}}
    <section class="filter-panel card" aria-label="Filter Peta Parkir">
        <div class="filter-grid">
            <div class="filter-group">
                <label for="filterKecamatan" class="filter-label">
                    <i class="bi bi-building"></i> Kecamatan
                </label>
                <select id="filterKecamatan" class="form-select">
                    <option value="">Semua Kecamatan</option>
                    @if (!empty($kecamatans))
                        @foreach ($kecamatans as $kec)
                            <option value="{{ $kec }}">{{ $kec }}</option>
                        @endforeach
                    @else
                        <option value="Pekanbaru Kota">Pekanbaru Kota</option>
                        <option value="Sukajadi">Sukajadi</option>
                        <option value="Sail">Sail</option>
                        <option value="Marpoyan Damai">Marpoyan Damai</option>
                        <option value="Bukit Raya">Bukit Raya</option>
                        <option value="Tuah Madani">Tuah Madani</option>
                        <option value="Binawidya">Binawidya</option>
                        <option value="Payung Sekaki">Payung Sekaki</option>
                        <option value="Senapelan">Senapelan</option>
                        <option value="Tenayan Raya">Tenayan Raya</option>
                        <option value="Rumbai">Rumbai</option>
                    @endif
                </select>
            </div>

            <div class="filter-group">
                <label for="filterZona" class="filter-label">
                    <i class="bi bi-layers"></i> Zona / Ruas Jalan
                </label>
                <select id="filterZona" class="form-select">
                    <option value="">Semua Zona</option>
                    @if (!empty($zonas))
                        @foreach ($zonas as $zona)
                            <option value="{{ $zona->id ?? $zona['id'] }}">
                                {{ $zona->nama_ruas ?? $zona['nama_ruas'] }} ({{ $zona->kecamatan ?? $zona['kecamatan'] }})
                            </option>
                        @endforeach
                    @else
                        <option value="1">Jl. Cut Nyak Dien (Sukajadi)</option>
                        <option value="2">Jl. Jend. Sudirman (Pekanbaru Kota)</option>
                        <option value="3">Jl. Saleh Abbas (Senapelan)</option>
                        <option value="4">Jl. Tuanku Tambusai (Marpoyan Damai)</option>
                        <option value="5">Jl. Riau (Payung Sekaki)</option>
                        <option value="6">Jl. HR. Soebrantas (Tuah Madani)</option>
                    @endif
                </select>
            </div>

            <div class="filter-group">
                <label for="filterStatus" class="filter-label">
                    <i class="bi bi-traffic-light"></i> Status Peta (`status_peta`)
                </label>
                <select id="filterStatus" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="hijau">Hijau — Tertib &amp; Diizinkan</option>
                    <option value="kuning">Kuning — Perlu Pembinaan</option>
                    <option value="merah">Merah — Melanggar / Dilarang</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="button" id="btnResetFilter" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
                <button type="button" id="btnCenterPekanbaru" class="btn btn-primary">
                    <i class="bi bi-crosshair"></i> Pusatkan Peta
                </button>
            </div>
        </div>
    </section>

    {{-- Kontainer Utama Peta Leaflet.js + OpenStreetMap --}}
    <section class="map-section card">
        <div class="map-header">
            <div class="map-title-group">
                <h2 class="section-title">Peta Sebaran Titik Parkir Kota Pekanbaru</h2>
                <p class="section-subtitle">
                    Data diambil dari <code>GET /api/titik</code>. Klik marker untuk melihat informasi publik tanpa data pribadi petugas/juru parkir.
                </p>
            </div>
            <div class="map-legend" aria-label="Legenda Marker">
                <span class="legend-item"><span class="legend-dot dot-green"></span> Hijau (Tertib)</span>
                <span class="legend-item"><span class="legend-dot dot-yellow"></span> Kuning (Pembinaan)</span>
                <span class="legend-item"><span class="legend-dot dot-red"></span> Merah (Pelanggaran)</span>
            </div>
        </div>

        <div class="map-container-wrapper">
            <div id="petaPekanbaru" class="leaflet-map-canvas" role="region" aria-label="Peta Interaktif Kota Pekanbaru"></div>
        </div>
    </section>

    {{-- Daftar Ringkas Titik Parkir (Sinkron dengan Filter & API) --}}
    <section id="daftar-titik" class="lapak-list-section card">
        <div class="section-header-row">
            <div>
                <h2 class="section-title">Direktori Titik Parkir Terdaftar</h2>
                <p class="section-subtitle">Menampilkan titik parkir sesuai filter Kecamatan, Zona, dan Status Peta.</p>
            </div>
            <span class="result-count-badge" id="listResultCount">0 Lokasi</span>
        </div>

        <div class="lapak-cards-grid" id="lapakCardsGrid">
            {{-- Diisi secara dinamis oleh public/js/peta-pekanbaru.js --}}
        </div>
    </section>

    {{-- Informasi Tarif Retribusi Parkir Resmi Kota Pekanbaru --}}
    <section id="info-tarif" class="info-tarif-section card">
        <div class="section-header-row">
            <div>
                <h2 class="section-title">Acuan Tarif Retribusi Parkir Kota Pekanbaru</h2>
                <p class="section-subtitle">Tarif retribusi mengacu pada data resmi tabel zona masing-masing ruas jalan.</p>
            </div>
        </div>
        <div class="tarif-grid">
            <div class="tarif-item">
                <div class="tarif-icon"><i class="bi bi-bicycle"></i></div>
                <div>
                    <h4>Roda 2 (Sepeda Motor)</h4>
                    <p class="tarif-price">Rp 1.000 — Rp 2.000 <small>/ sekali parkir (sesuai zona)</small></p>
                </div>
            </div>
            <div class="tarif-item">
                <div class="tarif-icon"><i class="bi bi-car-front-fill"></i></div>
                <div>
                    <h4>Roda 4 (Mobil Penumpang)</h4>
                    <p class="tarif-price">Rp 2.000 — Rp 3.000 <small>/ sekali parkir (sesuai zona)</small></p>
                </div>
            </div>
            <div class="tarif-item">
                <div class="tarif-icon"><i class="bi bi-shield-exclamation"></i></div>
                <div>
                    <h4>Privasi Data Publik</h4>
                    <p class="tarif-note">Peta publik hanya menampilkan data titik parkir, ruas zona, dan status ketertiban tanpa nomor HP atau identitas pribadi akun jukir.</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
    <script>
        window.API_TITIK_URL = "{{ url('/api/titik') }}";
        window.TITIK_DETAIL_BASE_URL = "{{ url('/peta/titik') }}";
        window.PEKANBARU_MAP_DATA = @json($titikParkir ?? null);
    </script>
    <script src="{{ asset('js/peta-pekanbaru.js') }}"></script>
@endpush