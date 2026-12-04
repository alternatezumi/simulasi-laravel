@extends('layouts.app')

@section('title', 'Pendaftaran Titik Parkir — Parkir Tertib Pekanbaru')
@section('breadcrumb', 'Pendaftaran Titik')
@section('page_title', 'Ajukan Titik Parkir Baru')

@section('content')
<div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
    <h2 style="margin-bottom: 1rem;">Form Pengajuan Titik Parkir</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
            <div>
                <label for="nama_titik">Nama Titik Parkir</label>
                <input type="text" id="nama_titik" name="nama_titik" value="{{ old('nama_titik') }}" required
                       style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label for="zona_id">Zona / Ruas Jalan</label>
                <select id="zona_id" name="zona_id" required style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
                    <option value="">-- Pilih Zona --</option>
                    @foreach ($zonas as $zona)
                        <option value="{{ $zona->id }}" @selected(old('zona_id') == $zona->id)>
                            {{ $zona->nama_ruas }} ({{ $zona->kecamatan }} - {{ $zona->status_zona }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="korwil_id">Korwil (Opsional)</label>
                <select id="korwil_id" name="korwil_id" style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
                    <option value="">-- Otomatis / Pilih Korwil --</option>
                    @foreach ($korwils as $korwil)
                        <option value="{{ $korwil->id }}" @selected(old('korwil_id') == $korwil->id)>
                            {{ $korwil->nama_korwil }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                <input type="text" id="jenis_kendaraan" name="jenis_kendaraan" value="{{ old('jenis_kendaraan', 'Roda 2 & Roda 4') }}" required
                       style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label for="kapasitas">Kapasitas (unit)</label>
                <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', 20) }}" min="1" required
                       style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label for="jam_operasional">Jam Operasional</label>
                <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', '08:00 - 20:00') }}" required
                       style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', '0.5071000') }}" required
                       style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', '101.4478000') }}" required
                       style="width: 100%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label for="foto_titik">Foto Lokasi (Opsional)</label>
                <input type="file" id="foto_titik" name="foto_titik" accept="image/*"
                       style="width: 100%; padding: 0.4rem; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">
            <i class="bi bi-send"></i> Kirim Pengajuan
        </button>
    </form>
</div>

<div class="card" style="padding: 1.5rem;">
    <h3 style="margin-bottom: 1rem;">Riwayat Pengajuan Saya</h3>
    @if ($riwayat->isEmpty())
        <p>Belum ada pengajuan titik parkir.</p>
    @else
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 0.5rem;">Nama Titik</th>
                    <th style="padding: 0.5rem;">Zona</th>
                    <th style="padding: 0.5rem;">Status Peta</th>
                    <th style="padding: 0.5rem;">Status Izin</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayat as $item)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 0.5rem;">{{ $item->nama_titik }}</td>
                        <td style="padding: 0.5rem;">{{ $item->zona->nama_ruas ?? '-' }}</td>
                        <td style="padding: 0.5rem;">{{ strtoupper($item->status_peta) }}</td>
                        <td style="padding: 0.5rem;">{{ $item->perizinan->status ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
