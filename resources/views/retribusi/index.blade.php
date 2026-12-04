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
            radial-gradient(circle at 12% 10%, rgba(6, 182, 212, 0.11), transparent 34%),
            radial-gradient(circle at 88% 88%, rgba(99, 102, 241, 0.13), transparent 36%),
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

    .pt-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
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

    .pt-stat-card {
        padding: 1.15rem 1.25rem;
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

    .pt-stat-label {
        font-size: 0.8rem;
        color: #94a3b8;
        margin-bottom: 0.35rem;
    }

    .pt-stat-value {
        font-family: 'JetBrains Mono', monospace;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.2;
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

    .pt-table-card {
        padding: 1.25rem;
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
        padding: 0.85rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        white-space: nowrap;
    }

    .pt-table tbody td {
        padding: 0.9rem 0.85rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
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
        white-space: nowrap;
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
        padding: 0.48rem 0.9rem;
        cursor: pointer;
        white-space: nowrap;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .pt-btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -5px rgba(6, 182, 212, 0.48), 0 4px 12px -4px rgba(99, 102, 241, 0.45);
    }

    /* Custom Confirmation Modal Mandiri */
    .pt-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(3, 7, 18, 0.78);
        backdrop-filter: blur(6px);
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .pt-modal-backdrop.is-open {
        display: flex;
    }

    .pt-modal-box {
        width: 100%;
        max-width: 440px;
        background: rgba(17, 24, 39, 0.96);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 1rem;
        padding: 1.35rem;
        color: #f8fafc;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.7);
    }

    .pt-modal-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.85rem;
    }

    .pt-modal-title {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: #ffffff;
    }

    .pt-modal-close {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #cbd5e1;
        width: 30px;
        height: 30px;
        border-radius: 0.5rem;
        cursor: pointer;
    }

    .pt-modal-foot {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 1.2rem;
    }

    .pt-btn-ghost {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #cbd5e1;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.48rem 0.9rem;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .pt-shell {
            padding: 1.1rem;
        }
        .pt-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pt-shell">
    <div class="pt-topbar">
        <div>
            <h2 class="pt-page-title">Manajemen Retribusi Dishub</h2>
            <p class="pt-page-desc">
                ParkirTertib • Pantau kode referensi tagihan &amp; konfirmasi pelunasan retribusi resmi
            </p>
        </div>
        <span class="pt-chip-cyan">Tim Vectora • Petugas Retribusi</span>
    </div>

    @if (session('success'))
        <div class="pt-alert pt-alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="pt-alert pt-alert-error">{{ session('error') }}</div>
    @endif

    {{-- KARTU RINGKASAN --}}
    <div class="pt-stats-grid">
        <div class="pt-card pt-stat-card pt-line-cyan">
            <div class="pt-stat-label">Total Tagihan ({{ $totalTagihanCount }} Data)</div>
            <div class="pt-stat-value" style="color: #ffffff;">
                Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}
            </div>
        </div>

        <div class="pt-card pt-stat-card pt-line-emerald">
            <div class="pt-stat-label">Total Lunas ({{ $totalLunasCount }} Data)</div>
            <div class="pt-stat-value" style="color: #10b981;">
                Rp {{ number_format($totalLunasNominal, 0, ',', '.') }}
            </div>
        </div>

        <div class="pt-card pt-stat-card pt-line-rose">
            <div class="pt-stat-label">Belum Lunas ({{ $totalBelumLunasCount }} Data)</div>
            <div class="pt-stat-value" style="color: #f87171;">
                Rp {{ number_format($totalBelumLunasNominal, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- TABEL TAGIHAN RETRIBUSI --}}
    <div class="pt-card pt-table-card">
        <div class="pt-table-wrap">
            <table class="pt-table">
                <thead>
                    <tr>
                        <th>Kode Referensi</th>
                        <th>Nama Titik Parkir</th>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                        <th style="text-align: right;">Aksi</th>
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
                            <td style="font-weight: 600; color: #ffffff;">
                                {{ $item->titikParkir->nama_titik ?? '-' }}
                            </td>
                            <td style="color: #cbd5e1;">
                                {{ $item->periode ?? '-' }}
                            </td>
                            <td class="pt-mono" style="font-weight: 600; color: #ffffff;">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($isLunas)
                                    <span class="pt-badge-pill pt-badge-lunas">Lunas</span>
                                @else
                                    <span class="pt-badge-pill pt-badge-unpaid">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="pt-mono" style="font-size: 0.78rem; color: #94a3b8;">
                                {{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td style="text-align: right;">
                                @if (! $isLunas)
                                    {{-- Placeholder action untuk modul be-retribusi: sesuaikan URL/route jika nama route di be-retribusi berbeda --}}
                                    <button
                                        type="button"
                                        class="pt-btn-confirm pt-bayar-trigger"
                                        data-action="{{ url('/retribusi/' . $item->id . '/bayar') }}"
                                        data-kode="{{ $item->kode_referensi ?? '-' }}"
                                        data-nominal="Rp {{ number_format($item->nominal, 0, ',', '.') }}"
                                    >
                                        Konfirmasi Lunas
                                    </button>
                                @else
                                    <span style="font-size: 0.78rem; color: rgba(110, 231, 183, 0.75);">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2.5rem 1rem; color: rgba(148, 163, 184, 0.75);">
                                Belum ada data tagihan retribusi yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL KONFIRMASI PELUNASAN --}}
    <div class="pt-modal-backdrop" id="ptConfirmBayarModal" aria-hidden="true">
        <div class="pt-modal-box">
            {{-- Form action diisi dinamis dari tombol Konfirmasi Lunas (placeholder url('/retribusi/' . $item->id . '/bayar') untuk be-retribusi) --}}
            <form method="POST" id="ptConfirmBayarForm" action="">
                @csrf
                <div class="pt-modal-head">
                    <h5 class="pt-modal-title">Konfirmasi Pelunasan Retribusi</h5>
                    <button type="button" class="pt-modal-close" id="ptCloseBayarModal" aria-label="Tutup">✕</button>
                </div>
                <p style="margin: 0; font-size: 0.86rem; line-height: 1.55; color: #cbd5e1;">
                    Apakah Anda yakin ingin mengonfirmasi tagihan dengan kode referensi
                    <strong id="ptModalKode" class="pt-mono" style="color: #22d3ee;">-</strong>
                    sebesar <strong id="ptModalNominal" class="pt-mono" style="color: #ffffff;">-</strong> sebagai <strong style="color: #6ee7b7;">Lunas</strong>?
                </p>
                <div class="pt-modal-foot">
                    <button type="button" class="pt-btn-ghost" id="ptCancelBayarModal">Batal</button>
                    <button type="submit" class="pt-btn-confirm">Ya, Konfirmasi Lunas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('ptConfirmBayarModal');
    const form = document.getElementById('ptConfirmBayarForm');
    const kodeEl = document.getElementById('ptModalKode');
    const nominalEl = document.getElementById('ptModalNominal');
    const closeBtn = document.getElementById('ptCloseBayarModal');
    const cancelBtn = document.getElementById('ptCancelBayarModal');

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.pt-bayar-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            form.action = btn.getAttribute('data-action') || '';
            kodeEl.textContent = btn.getAttribute('data-kode') || '-';
            nominalEl.textContent = btn.getAttribute('data-nominal') || '-';
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });
});
</script>
@endsection