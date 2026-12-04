@extends('layouts.app')

@section('content')
@php
    $items = $pengajuan ?? $antrean ?? collect();
    $statPending = $totalPending ?? $pendingCount ?? (is_countable($items) ? collect($items)->count() : 0);
    $statApproved = $totalApproved ?? $approvedCount ?? 0;
    $statRejected = $totalRejected ?? $rejectedCount ?? 0;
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
            radial-gradient(circle at 10% 10%, rgba(6, 182, 212, 0.11), transparent 34%),
            radial-gradient(circle at 90% 88%, rgba(99, 102, 241, 0.13), transparent 36%),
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

    .pt-chip-indigo {
        display: inline-flex;
        align-items: center;
        padding: 0.42rem 0.9rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        background: rgba(99, 102, 241, 0.14);
        color: #a5b4fc;
        border: 1px solid rgba(99, 102, 241, 0.35);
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
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pt-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px -12px rgba(6, 182, 212, 0.3);
    }

    .pt-line-amber::before,
    .pt-line-emerald::before,
    .pt-line-rose::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
    }

    .pt-line-amber::before {
        background: linear-gradient(90deg, #f59e0b, #fbbf24);
    }

    .pt-line-emerald::before {
        background: linear-gradient(90deg, #10b981, #34d399);
    }

    .pt-line-rose::before {
        background: linear-gradient(90deg, #ef4444, #fb7185);
    }

    .pt-stat-label {
        font-size: 0.8rem;
        color: #94a3b8;
        margin-bottom: 0.3rem;
    }

    .pt-stat-value {
        font-family: 'JetBrains Mono', monospace;
        font-size: 1.65rem;
        font-weight: 700;
        line-height: 1.1;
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

    .pt-mono {
        font-family: 'JetBrains Mono', monospace;
    }

    .pt-photo-cell {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
    }

    .pt-thumb {
        width: 56px;
        height: 40px;
        object-fit: cover;
        border-radius: 0.45rem;
        border: 1px solid rgba(255, 255, 255, 0.14);
        cursor: pointer;
    }

    .pt-btn-preview {
        background: rgba(6, 182, 212, 0.12);
        border: 1px solid rgba(6, 182, 212, 0.35);
        color: #67e8f9;
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 0.5rem;
        padding: 0.3rem 0.6rem;
        cursor: pointer;
    }

    .pt-badge-pending {
        display: inline-flex;
        align-items: center;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 600;
        background: rgba(245, 158, 11, 0.14);
        color: #fcd34d;
        border: 1px solid rgba(245, 158, 11, 0.45);
        box-shadow: 0 0 12px -4px rgba(245, 158, 11, 0.5);
    }

    .pt-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
    }

    .pt-btn-approve {
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(16, 185, 129, 0.55);
        color: #6ee7b7;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.46rem 0.85rem;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pt-btn-approve:hover {
        background: #10b981;
        color: #052e16;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px -4px rgba(16, 185, 129, 0.55);
    }

    .pt-btn-reject {
        background: rgba(239, 68, 68, 0.16);
        border: 1px solid rgba(239, 68, 68, 0.5);
        color: #fca5a5;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.46rem 0.85rem;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pt-btn-reject:hover {
        background: #ef4444;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px -4px rgba(239, 68, 68, 0.55);
    }

    /* Custom Modal Mandiri (Zero Dependency) */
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
        max-width: 500px;
        background: rgba(17, 24, 39, 0.96);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 1rem;
        padding: 1.35rem;
        color: #f8fafc;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.7);
    }

    .pt-modal-box.is-wide {
        max-width: 720px;
    }

    .pt-modal-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .pt-modal-title {
        margin: 0;
        font-size: 1.05rem;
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
        font-size: 1rem;
        line-height: 1;
    }

    .pt-modal-close:hover {
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.35);
    }

    .pt-textarea {
        display: block;
        width: 100%;
        background: rgba(9, 13, 22, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #f8fafc;
        border-radius: 0.7rem;
        padding: 0.7rem 0.85rem;
        font-size: 0.88rem;
        margin-top: 0.4rem;
    }

    .pt-textarea:focus {
        border-color: rgba(239, 68, 68, 0.65);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18);
        outline: none;
    }

    .pt-modal-foot {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 1.15rem;
    }

    .pt-btn-ghost {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #cbd5e1;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.46rem 0.9rem;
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
            <h2 class="pt-page-title">Antrean Verifikasi Perizinan Dishub</h2>
            <p class="pt-page-desc">
                ParkirTertib • Tinjau kelayakan lokasi, foto lapangan, dan terbitkan status izin
            </p>
        </div>
        <span class="pt-chip-indigo">Tim Vectora • Verifikator Dishub</span>
    </div>

    @if (session('success'))
        <div class="pt-alert pt-alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="pt-alert pt-alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- STATISTIK RINGKAS --}}
    <div class="pt-stats-grid">
        <div class="pt-card pt-stat-card pt-line-amber">
            <div>
                <div class="pt-stat-label">Antrean Pending</div>
                <div class="pt-stat-value" style="color: #fbbf24;">{{ $statPending }}</div>
            </div>
            <span style="font-size: 1.5rem; color: #f59e0b;">⏳</span>
        </div>

        <div class="pt-card pt-stat-card pt-line-emerald">
            <div>
                <div class="pt-stat-label">Disetujui (Approved)</div>
                <div class="pt-stat-value" style="color: #10b981;">{{ $statApproved }}</div>
            </div>
            <span style="font-size: 1.5rem; color: #10b981;">✓</span>
        </div>

        <div class="pt-card pt-stat-card pt-line-rose">
            <div>
                <div class="pt-stat-label">Ditolak (Rejected)</div>
                <div class="pt-stat-value" style="color: #ef4444;">{{ $statRejected }}</div>
            </div>
            <span style="font-size: 1.5rem; color: #ef4444;">✕</span>
        </div>
    </div>

    {{-- TABEL ANTREAN VERIFIKASI --}}
    <div class="pt-card pt-table-card">
        <div class="pt-table-wrap">
            <table class="pt-table">
                <thead>
                    <tr>
                        <th>Nama Titik &amp; Jenis Kendaraan</th>
                        <th>Ruas Zona &amp; Kecamatan</th>
                        <th>Koordinat</th>
                        <th>Foto Titik</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan ?? $antrean ?? [] as $item)
                        @php
                            $titik = $item->titikParkir ?? $item;
                            $zona = $titik->zona ?? null;
                            $status = $item->status ?? ($item->perizinan->status ?? 'Pending');
                            $fotoPath = $titik->foto_titik ?? null;
                            $fotoUrl = $fotoPath
                                ? (str_starts_with($fotoPath, 'http') ? $fotoPath : asset('storage/' . ltrim($fotoPath, '/')))
                                : null;
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: #ffffff;">{{ $titik->nama_titik ?? '-' }}</div>
                                <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.18rem;">
                                    {{ $titik->jenis_kendaraan ?? '-' }}
                                    @if (!empty($titik->kapasitas))
                                        • Kapasitas {{ $titik->kapasitas }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="color: #ffffff;">{{ $zona->nama_ruas ?? '-' }}</div>
                                <div style="font-size: 0.78rem; color: #94a3b8;">{{ $zona->kecamatan ?? '-' }}</div>
                            </td>
                            <td class="pt-mono" style="font-size: 0.78rem; color: #67e8f9;">
                                {{ $titik->latitude ?? '-' }},<br>
                                {{ $titik->longitude ?? '-' }}
                            </td>
                            <td>
                                @if ($fotoUrl)
                                    <div class="pt-photo-cell">
                                        <img
                                            src="{{ $fotoUrl }}"
                                            alt="Foto {{ $titik->nama_titik ?? 'Titik Parkir' }}"
                                            class="pt-thumb pt-preview-trigger"
                                            data-img="{{ $fotoUrl }}"
                                            data-title="{{ $titik->nama_titik ?? 'Foto Titik Parkir' }}"
                                        >
                                        <button
                                            type="button"
                                            class="pt-btn-preview pt-preview-trigger"
                                            data-img="{{ $fotoUrl }}"
                                            data-title="{{ $titik->nama_titik ?? 'Foto Titik Parkir' }}"
                                        >
                                            Lihat
                                        </button>
                                    </div>
                                @else
                                    <span style="font-size: 0.78rem; color: rgba(148, 163, 184, 0.7);">Tidak ada foto</span>
                                @endif
                            </td>
                            <td>
                                <span class="pt-badge-pending">{{ $status }}</span>
                            </td>
                            <td style="text-align: right;">
                                <div class="pt-actions">
                                    <form method="POST" action="{{ route('verifikasi.approve', $item->id) }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="pt-btn-approve">Approve</button>
                                    </form>

                                    <button
                                        type="button"
                                        class="pt-btn-reject pt-reject-trigger"
                                        data-action="{{ route('verifikasi.reject', $item->id) }}"
                                        data-title="{{ $titik->nama_titik ?? 'Titik Parkir' }}"
                                    >
                                        Reject
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2.5rem 1rem; color: rgba(148, 163, 184, 0.75);">
                                Tidak ada pengajuan yang menunggu verifikasi saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL PREVIEW FOTO --}}
    <div class="pt-modal-backdrop" id="ptPhotoModal" aria-hidden="true">
        <div class="pt-modal-box is-wide">
            <div class="pt-modal-head">
                <h5 class="pt-modal-title" id="ptPhotoModalLabel">Preview Foto Titik</h5>
                <button type="button" class="pt-modal-close" data-pt-close="ptPhotoModal" aria-label="Tutup">✕</button>
            </div>
            <div style="text-align: center;">
                <img id="ptPhotoModalImg" src="" alt="Preview Foto" style="max-width: 100%; max-height: 70vh; border-radius: 0.75rem; border: 1px solid rgba(255,255,255,0.1);">
            </div>
        </div>
    </div>

    {{-- MODAL REJECT CATATAN --}}
    <div class="pt-modal-backdrop" id="ptRejectModal" aria-hidden="true">
        <div class="pt-modal-box">
            <form method="POST" id="ptRejectForm" action="">
                @csrf
                <div class="pt-modal-head">
                    <h5 class="pt-modal-title">Tolak Pengajuan Titik</h5>
                    <button type="button" class="pt-modal-close" data-pt-close="ptRejectModal" aria-label="Tutup">✕</button>
                </div>
                <p style="margin: 0 0 0.85rem 0; font-size: 0.84rem; color: #cbd5e1;">
                    Anda akan menolak pengajuan <strong id="ptRejectTargetName" style="color: #ffffff;">-</strong>. Berikan alasan yang jelas untuk pemohon:
                </p>
                <label for="ptRejectCatatan" style="display: block; font-size: 0.8rem; font-weight: 600; color: #e2e8f0;">
                    Catatan Penolakan
                </label>
                <textarea
                    id="ptRejectCatatan"
                    name="catatan"
                    rows="3"
                    class="pt-textarea"
                    placeholder="Contoh: Lokasi berada di zona larangan parkir / foto kurang jelas"
                    required
                ></textarea>
                <div class="pt-modal-foot">
                    <button type="button" class="pt-btn-ghost" data-pt-close="ptRejectModal">Batal</button>
                    <button type="submit" class="pt-btn-reject">Kirim Penolakan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoModal = document.getElementById('ptPhotoModal');
    const photoModalImg = document.getElementById('ptPhotoModalImg');
    const photoModalLabel = document.getElementById('ptPhotoModalLabel');

    const rejectModal = document.getElementById('ptRejectModal');
    const rejectForm = document.getElementById('ptRejectForm');
    const rejectTargetName = document.getElementById('ptRejectTargetName');
    const rejectCatatan = document.getElementById('ptRejectCatatan');

    function openModal(modal) {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal(modal) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.pt-preview-trigger').forEach(function (el) {
        el.addEventListener('click', function () {
            photoModalImg.src = el.getAttribute('data-img') || '';
            photoModalLabel.textContent = el.getAttribute('data-title') || 'Preview Foto Titik';
            openModal(photoModal);
        });
    });

    document.querySelectorAll('.pt-reject-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            rejectForm.action = btn.getAttribute('data-action') || '';
            rejectTargetName.textContent = btn.getAttribute('data-title') || 'Titik Parkir';
            rejectCatatan.value = '';
            openModal(rejectModal);
            setTimeout(function () { rejectCatatan.focus(); }, 60);
        });
    });

    document.querySelectorAll('[data-pt-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(btn.getAttribute('data-pt-close'));
            if (target) closeModal(target);
        });
    });

    [photoModal, rejectModal].forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal(photoModal);
            closeModal(rejectModal);
        }
    });
});
</script>
@endsection