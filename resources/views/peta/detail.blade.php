@extends('layouts.app')

@section('title', ($titik->nama_titik ?? $titik['nama_titik'] ?? 'Detail Titik Parkir') . ' — Parkir Tertib Pekanbaru')
@section('breadcrumb', 'Detail Titik Parkir')
@section('page_title', 'Detail Titik Parkir')

@section('content')
@php
    // Mendukung model Eloquent ($titik) atau array asosiatif dari Controller, maupun fallback preview JS
    $titikId = is_object($titik ?? null) ? ($titik->id ?? 1) : ($titik['id'] ?? ($id ?? 1));
    $namaTitik = is_object($titik ?? null) ? ($titik->nama_titik ?? 'Memuat Titik Parkir...') : ($titik['nama_titik'] ?? 'Memuat Titik Parkir...');
    $namaRuas = is_object($titik ?? null) ? ($titik->zona->nama_ruas ?? $titik->nama_ruas ?? '-') : ($titik['nama_ruas'] ?? '-');
    $kecamatan = is_object($titik ?? null) ? ($titik->zona->kecamatan ?? $titik->kecamatan ?? '-') : ($titik['kecamatan'] ?? '-');
    $jamOperasional = is_object($titik ?? null) ? ($titik->jam_operasional ?? '-') : ($titik['jam_operasional'] ?? '-');
    $fotoTitik = is_object($titik ?? null) ? ($titik->foto_titik ?? null) : ($titik['foto_titik'] ?? null);

    // Payload aman untuk JS (tanpa data pribadi user/jukir)
    $titikPayload = null;
    if (isset($titik)) {
        $titikPayload = [
            'id'              => $titikId,
            'nama_titik'      => $namaTitik,
            'jenis_kendaraan' => is_object($titik) ? ($titik->jenis_kendaraan ?? '-') : ($titik['jenis_kendaraan'] ?? '-'),
            'kapasitas'       => is_object($titik) ? ($titik->kapasitas ?? 0) : ($titik['kapasitas'] ?? 0),
            'latitude'        => is_object($titik) ? ($titik->latitude ?? null) : ($titik['latitude'] ?? null),
            'longitude'       => is_object($titik) ? ($titik->longitude ?? null) : ($titik['longitude'] ?? null),
            'foto_titik'      => $fotoTitik,
            'jam_operasional' => $jamOperasional,
            'status_peta'     => is_object($titik) ? ($titik->status_peta ?? 'hijau') : ($titik['status_peta'] ?? 'hijau'),
            'nama_ruas'       => $namaRuas,
            'kecamatan'       => $kecamatan,
            'status_zona'     => is_object($titik) ? ($titik->zona->status_zona ?? 'diizinkan') : ($titik['status_zona'] ?? 'diizinkan'),
            'jam_mulai'       => is_object($titik) ? ($titik->zona->jam_mulai ?? null) : ($titik['jam_mulai'] ?? null),
            'jam_selesai'     => is_object($titik) ? ($titik->zona->jam_selesai ?? null) : ($titik['jam_selesai'] ?? null),
            'tarif_retribusi' => is_object($titik) ? ($titik->zona->tarif_retribusi ?? null) : ($titik['tarif_retribusi'] ?? null),
            'nama_korwil'     => is_object($titik) ? ($titik->korwil->nama_korwil ?? null) : ($titik['nama_korwil'] ?? null),
            'kawasan'         => is_object($titik) ? ($titik->korwil->kawasan ?? null) : ($titik['kawasan'] ?? null),
            'status_izin'     => is_object($titik) ? ($titik->perizinan->status ?? null) : ($titik['status_izin'] ?? null),
            'masa_berlaku'    => is_object($titik) ? ($titik->perizinan->masa_berlaku ?? null) : ($titik['masa_berlaku'] ?? null),
            'verified_at'     => is_object($titik) ? ($titik->perizinan->verified_at ?? null) : ($titik['verified_at'] ?? null),
        ];
    }
@endphp

<div class="detail-page" id="detailTitikPage" data-titik-id="{{ $titikId }}">

    {{-- Top Action Bar --}}
    <div class="detail-topbar">
        <a href="{{ Route::has('peta.index') ? route('peta.index') : url('/peta') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Peta Publik
        </a>
        <div class="detail-topbar-actions">
            <a href="#" id="btnGoogleMaps" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                <i class="bi bi-sign-turn-right-fill"></i> Rute Google Maps
            </a>
        </div>
    </div>

    {{-- Header Card Status Titik Parkir --}}
    <section class="detail-hero card">
        <div class="detail-hero-main">
            <div class="detail-badges">
                <span class="kode-badge" id="detailIdBadge">ID #{{ $titikId }}</span>
                <span class="status-pill" id="detailStatusBadge">Memuat Status...</span>
                <span class="zona-pill" id="detailStatusZona">Zona: -</span>
            </div>
            <h2 class="detail-title" id="detailNamaTitik">{{ $namaTitik }}</h2>
            <p class="detail-address" id="detailAlamat">
                <i class="bi bi-geo-alt-fill"></i>
                <span>{{ $namaRuas }}, Kec. {{ $kecamatan }}, Kota Pekanbaru</span>
            </p>
        </div>
        <div class="detail-hero-meta">
            <div class="meta-box">
                <span class="meta-label">Kecamatan</span>
                <strong class="meta-value" id="detailKecamatan">{{ $kecamatan }}</strong>
            </div>
            <div class="meta-box">
                <span class="meta-label">Jam Operasional</span>
                <strong class="meta-value" id="detailJam">{{ $jamOperasional }}</strong>
            </div>
        </div>
    </section>

    {{-- Grid Konten Detail: Spesifikasi Titik & Zona + Mini Map --}}
    <div class="detail-grid">
        {{-- Kolom Kiri: Data dari titik_parkir, zona, korwil, perizinan --}}
        <div class="detail-left-col">
            <section class="card detail-info-card">
                <h3 class="card-section-title"><i class="bi bi-card-checklist"></i> Informasi Operasional Titik Parkir</h3>
                <div class="spec-grid">
                    <div class="spec-item">
                        <span class="spec-label">Jenis Kendaraan</span>
                        <strong class="spec-value" id="detailJenisKendaraan">-</strong>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Kapasitas Parkir</span>
                        <strong class="spec-value" id="detailKapasitas">-</strong>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Tarif Retribusi Zona</span>
                        <strong class="spec-value text-primary" id="detailTarifRetribusi">-</strong>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Jam Berlaku Zona</span>
                        <strong class="spec-value" id="detailJamZona">-</strong>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Wilayah Korwil</span>
                        <strong class="spec-value" id="detailKorwil">-</strong>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Status Perizinan</span>
                        <strong class="spec-value" id="detailStatusIzin">-</strong>
                    </div>
                </div>

                <div class="detail-notes-box">
                    <h4><i class="bi bi-info-circle-fill"></i> Masa Berlaku &amp; Verifikasi</h4>
                    <p id="detailInfoIzin">Masa berlaku izin: - | Diverifikasi pada: -</p>
                </div>

                <div class="privacy-notice">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Sesuai kebijakan privasi publik, halaman ini tidak menampilkan nama pribadi, email, maupun nomor HP petugas/jukir.</span>
                </div>
            </section>

            {{-- Foto Titik Parkir (jika tersedia pada kolom foto_titik) --}}
            <section class="card detail-history-card" id="detailFotoCard">
                <h3 class="card-section-title"><i class="bi bi-camera-fill"></i> Dokumentasi Titik Parkir</h3>
                <div id="detailFotoWrapper">
                    <p class="section-subtitle">Foto lokasi titik parkir belum tersedia.</p>
                </div>
            </section>
        </div>

        {{-- Kolom Kanan: Mini Map Lokasi --}}
        <div class="detail-right-col">
            <section class="card detail-map-card">
                <h3 class="card-section-title"><i class="bi bi-map"></i> Lokasi Presisi pada Peta</h3>
                <div id="miniMapLapak" class="mini-map-canvas" aria-label="Peta Lokasi Titik Parkir"></div>
                <div class="coord-footer">
                    <span>Koordinat: <code id="detailKoordinat">-</code></span>
                </div>
            </section>
        </div>
    </div>

</div>
@endsection

@push('scripts')
    <script>
        window.DETAIL_TITIK_DATA = @json($titikPayload);
    </script>
    <script src="{{ asset('js/peta-pekanbaru.js') }}"></script>
    <script src="{{ asset('js/detail-titik-parkir.js') }}"></script>
@endpush