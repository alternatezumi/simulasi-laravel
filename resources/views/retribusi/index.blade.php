@extends('layouts.app')

@section('content')
@php
    $collection = collect($tagihan ?? []);
    $totalTagihanCount = $collection->count();
    $totalTagihanNominal = $collection->sum('nominal');

    $lunasItems = $collection->filter(fn ($t) => strtolower((string) ($t->status ?? '')) === 'lunas');
    $totalLunasCount = $lunasItems->count();
    $totalLunasNominal = $lunasItems->sum('nominal');

    $belumLunasItems = $collection->filter(fn ($t) => strtolower((string) ($t->status ?? '')) !== 'lunas');
    $totalBelumLunasCount = $belumLunasItems->count();
    $totalBelumLunasNominal = $belumLunasItems->sum('nominal');
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

    .pt-shell {
        background:
            radial-gradient(circle at 12% 10%, rgba(6, 182, 212, 0.11), transparent 34%),
            radial-gradient(circle at 88% 88%, rgba(99, 102, 241, 0.13), transparent 36%),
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
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px -12px rgba(6, 182, 212, 0.3);
    }

    .pt-line-cyan::before,
    .pt-line-emerald::before,
    .pt-line-rose::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
    }

    .pt-line-cyan::before {
        background: linear-gradient(90deg, #06b6d4, #6366f1);
    }

    .pt-line-emerald::before {
        background: linear-gradient(90deg, #10b981, #34d399);
    }

    .pt-line-rose::before {
        background: linear-gradient(90deg, #f59e0b, #ef4444);
    }

    .pt-mono {
        font-family: 'JetBrains Mono', monospace;
    }

    .pt-ref-code {
        font-family: 'JetBrains Mono', monospace;
        color: #22d3ee;
        text-shadow: 0 0 12px rgba(6, 182, 212, 0.45);
        font-weight: 600;
        letter-spacing: 0.03em;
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
        padding: 0.9rem 0.85rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        white-space: nowrap;
    }

    .pt-table tbody td {
        padding: 0.9rem 0.85rem;
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .pt-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.025);
    }

    .pt-badge-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 600;
    }

    .pt-badge-lunas {
        background: rgba(16, 185, 129, 0.14);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.45);
        box-shadow: 0 0 12px -4px rgba(16, 185, 129, 0.5);
    }

    .pt-badge-unpaid {
        background: rgba(239, 68, 68, 0.14);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.45);
        box-shadow: 0 0 12px -4px rgba(239, 68, 68, 0.5);
    }

    .pt-btn-confirm {
        background: linear-gradient(135deg, #06b6d4 0%, #6366f1 100%);
        border: none;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.44rem 0.85rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .pt-btn-confirm:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -5px rgba(6, 182, 212, 0.48), 0 4px 12px -4px rgba(99, 102, 241, 0.45);
    }
</style>

<div class="pt-shell">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 pt-page-title mb-1">Manajemen Retribusi Dishub</h2>
            <p class="mb-0" style="color: rgba(226, 232, 240, 0.65); font-size: 0.86rem;">
                ParkirTertib • Pantau kode referensi tagihan &amp; konfirmasi pelunasan retribusi resmi
            </p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background: rgba(6, 182, 212, 0.12); color: #67e8f9; border: 1px solid rgba(6, 182, 212, 0.35);">
            Tim Vectora • Petugas Retribusi
        </span>
    </div>

    @if (session('success'))
        <div class="alert border-0 mb-4 py-2 px-3" style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.4) !important; color: #6ee7b7; border-radius: 0.75rem;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert border-0 mb-4 py-2 px-3" style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.4) !important; color: #fca5a5; border-radius: 0.75rem;">
            {{ session('error') }}
        </div>
    @endif

    {{-- KARTU RINGKASAN --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="pt-card pt-stat-card pt-line-cyan p-3">
                <div class="small" style="color: #94a3b8;">Total Tagihan ({{ $totalTagihanCount }} Data)</div>
                <div class="h4 fw-bold mb-0 mt-1 pt-mono text-white">
                    Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pt-card pt-stat-card pt-line-emerald p-3">
                <div class="small" style="color: #94a3b8;">Total Lunas ({{ $totalLunasCount }} Data)</div>
                <div class="h4 fw-bold mb-0 mt-1 pt-mono" style="color: #10b981;">
                    Rp {{ number_format($totalLunasNominal, 0, ',', '.') }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pt-card pt-stat-card pt-line-rose p-3">
                <div class="small" style="color: #94a3b8;">Belum Lunas ({{ $totalBelumLunasCount }} Data)</div>
                <div class="h4 fw-bold mb-0 mt-1 pt-mono" style="color: #f87171;">
                    Rp {{ number_format($totalBelumLunasNominal, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL TAGIHAN RETRIBUSI --}}
    <div class="pt-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-dark pt-table align-middle">
                <thead>
                    <tr>
                        <th>Kode Referensi</th>
                        <th>Nama Titik Parkir</th>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tagihan ?? [] as $item)
                        @php
                            $isLunas = strtolower((string) ($item->status ?? '')) === 'lunas';
                        @endphp
                        <tr>
                            <td>
                                <span class="pt-ref-code">{{ $item->kode_referensi ?? '-' }}</span>
                            </td>
                            <td class="fw-semibold text-white">
                                {{ $item->titikParkir->nama_titik ?? '-' }}
                            </td>
                            <td style="color: #cbd5e1;">
                                {{ $item->periode ?? '-' }}
                            </td>
                            <td class="pt-mono fw-semibold text-white">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($isLunas)
                                    <span class="pt-badge-pill pt-badge-lunas">Lunas</span>
                                @else
                                    <span class="pt-badge-pill pt-badge-unpaid">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="pt-mono small" style="color: #94a3b8;">
                                {{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-end">
                                @if (! $isLunas)
                                    {{-- Placeholder action untuk modul be-retribusi: sesuaikan URL/route jika nama route di be-retribusi berbeda --}}
                                    <form
                                        method="POST"
                                        action="{{ url('/retribusi/' . $item->id . '/bayar') }}"
                                        class="d-inline pt-confirm-bayar-form"
                                        data-kode="{{ $item->kode_referensi }}"
                                        data-nominal="Rp {{ number_format($item->nominal, 0, ',', '.') }}"
                                    >
                                        @csrf
                                        <button type="submit" class="btn pt-btn-confirm">
                                            Konfirmasi Lunas
                                        </button>
                                    </form>
                                @else
                                    <span class="small" style="color: rgba(110, 231, 183, 0.75);">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5" style="color: rgba(148, 163, 184, 0.75);">
                                Belum ada data tagihan retribusi yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.pt-confirm-bayar-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const kode = form.getAttribute('data-kode') || '-';
            const nominal = form.getAttribute('data-nominal') || '';
            const ok = window.confirm(
                'Konfirmasi pelunasan retribusi untuk kode referensi ' + kode + ' (' + nominal + ')?'
            );
            if (!ok) {
                event.preventDefault();
            }
        });
    });
});
</script>
@endsection