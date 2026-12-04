@extends('layouts.app')

@section('title', 'Verifikasi Perizinan — Parkir Tertib Pekanbaru')
@section('breadcrumb', 'Verifikasi Dishub')
@section('page_title', 'Antrean Verifikasi Perizinan')

@section('content')
<div class="card" style="padding: 1.5rem;">
    <h2 style="margin-bottom: 1rem;">Daftar Pengajuan Pending</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($antrean->isEmpty())
        <p>Tidak ada pengajuan yang menunggu verifikasi.</p>
    @else
        <div style="display: grid; gap: 1rem;">
            @foreach ($antrean as $izin)
                <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem;">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <div>
                            <h3 style="margin: 0;">{{ $izin->titikParkir->nama_titik }}</h3>
                            <p style="margin: 0.25rem 0; color: #475569; font-size: 0.9rem;">
                                Zona: {{ $izin->titikParkir->zona->nama_ruas ?? '-' }} ({{ $izin->titikParkir->zona->status_zona ?? '-' }})
                                | Pengaju: {{ $izin->titikParkir->user->name ?? '-' }}
                            </p>
                            <p style="margin: 0; font-size: 0.85rem; color: #64748b;">
                                Koordinat: {{ $izin->titikParkir->latitude }}, {{ $izin->titikParkir->longitude }}
                                | Kapasitas: {{ $izin->titikParkir->kapasitas }}
                            </p>
                        </div>
                        <div style="display: flex; gap: 0.5rem; align-items: flex-start; flex-wrap: wrap;">
                            <form method="POST" action="{{ route('verifikasi.approve', $izin->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-check-circle"></i> Approve (Hijau)
                                </button>
                            </form>

                            <form method="POST" action="{{ route('verifikasi.reject', $izin->id) }}" style="display: flex; gap: 0.35rem;">
                                @csrf
                                <input type="text" name="catatan" placeholder="Alasan penolakan..." required
                                       style="padding: 0.3rem 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem;">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-x-circle"></i> Reject (Merah)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
