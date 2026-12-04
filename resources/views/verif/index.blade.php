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

    .pt-shell {
        background:
            radial-gradient(circle at 10% 10%, rgba(6, 182, 212, 0.11), transparent 34%),
            radial-gradient(circle at 90% 88%, rgba(99, 102, 241, 0.13), transparent 36%),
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
        box-shadow: 0 0 12px rgba(245, 158, 11, 0.6);
    }

    .pt-line-emerald::before {
        background: linear-gradient(90deg, #10b981, #34d399);
        box-shadow: 0 0 12px rgba(16, 185, 129, 0.6);
    }

    .pt-line-rose::before {
        background: linear-gradient(90deg, #ef4444, #fb7185);
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.6);
    }

    .pt-mono {
        font-family: 'JetBrains Mono', monospace;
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

    .pt-thumb {
        width: 56px;
        height: 40px;
        object-fit: cover;
        border-radius: 0.45rem;
        border: 1px solid rgba(255, 255, 255, 0.14);
        cursor: pointer;
        transition: transform 0.18s ease, border-color 0.18s ease;
    }

    .pt-thumb:hover {
        transform: scale(1.05);
        border-color: #22d3ee;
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

    .pt-btn-approve {
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(16, 185, 129, 0.55);
        color: #6ee7b7;
        font-size: 0.78rem;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.42rem 0.8rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pt-btn-approve:hover {
        background: #10b981;
        color: #06281e;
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
        padding: 0.42rem 0.8rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .pt-btn-reject:hover {
        background: #ef4444;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px -4px rgba(239, 68, 68, 0.55);
    }

    .pt-btn-preview {
        background: rgba(6, 182, 212, 0.12);
        border: 1px solid rgba(6, 182, 212, 0.35);
        color: #67e8f9;
        font-size: 0.74rem;
        border-radius: 0.5rem;
        padding: 0.25rem 0.55rem;
    }

    .pt-modal-content {
        background: rgba(17, 24, 39, 0.94);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f8fafc;
        border-radius: 1rem;
    }

    .pt-textarea {
        background: rgba(9, 13, 22, 0.8) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #f8fafc !important;
        border-radius: 0.7rem !important;
    }

    .pt-textarea:focus {
        border-color: rgba(239, 68, 68, 0.65) !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18) !important;
    }
</style>

<div class="pt-shell">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 pt-page-title mb-1">Antrean Verifikasi Perizinan Dishub</h2>
            <p class="mb-0" style="color: rgba(226, 232, 240, 0.65); font-size: 0.86rem;">
                ParkirTertib • Tinjau kelayakan lokasi, foto lapangan, dan terbitkan status izin
            </p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background: rgba(99, 102, 241, 0.14); color: #a5b4fc; border: 1px solid rgba(99, 102, 241, 0.35);">
            Tim Vectora • Verifikator Dishub
        </span>
    </div>

    @if (session('success'))
        <div class="alert border-0 mb-4 py-2 px-3" style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.4) !important; color: #6ee7b7; border-radius: 0.75rem;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert border-0 mb-4 py-2 px-3" style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.4) !important; color: #fca5a5; border-radius: 0.75rem;">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- STATISTIK RINGKAS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="pt-card pt-stat-card pt-line-amber p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small" style="color: #94a3b8;">Antrean Pending</div>
                        <div class="h3 fw-bold mb-0 mt-1 pt-mono text-warning">{{ $statPending }}</div>
                    </div>
                    <span class="fs-4" style="color: #f59e0b;">⏳</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pt-card pt-stat-card pt-line-emerald p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small" style="color: #94a3b8;">Disetujui (Approved)</div>
                        <div class="h3 fw-bold mb-0 mt-1 pt-mono" style="color: #10b981;">{{ $statApproved }}</div>
                    </div>
                    <span class="fs-4" style="color: #10b981;">✓</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pt-card pt-stat-card pt-line-rose p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small" style="color: #94a3b8;">Ditolak (Rejected)</div>
                        <div class="h3 fw-bold mb-0 mt-1 pt-mono" style="color: #ef4444;">{{ $statRejected }}</div>
                    </div>
                    <span class="fs-4" style="color: #ef4444;">✕</span>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL ANTREAN VERIFIKASI --}}
    <div class="pt-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-dark pt-table align-middle">
                <thead>
                    <tr>
                        <th>Nama Titik &amp; Jenis Kendaraan</th>
                        <th>Ruas Zona &amp; Kecamatan</th>
                        <th>Koordinat</th>
                        <th>Foto Titik</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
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
                                <div class="fw-semibold text-white">{{ $titik->nama_titik ?? '-' }}</div>
                                <div class="small" style="color: #94a3b8;">
                                    {{ $titik->jenis_kendaraan ?? '-' }}
                                    @if (!empty($titik->kapasitas))
                                        • Kapasitas {{ $titik->kapasitas }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-white">{{ $zona->nama_ruas ?? '-' }}</div>
                                <div class="small" style="color: #94a3b8;">{{ $zona->kecamatan ?? '-' }}</div>
                            </td>
                            <td class="pt-mono small" style="color: #67e8f9;">
                                {{ $titik->latitude ?? '-' }},<br>
                                {{ $titik->longitude ?? '-' }}
                            </td>
                            <td>
                                @if ($fotoUrl)
                                    <div class="d-flex align-items-center gap-2">
                                        <img
                                            src="{{ $fotoUrl }}"
                                            alt="Foto {{ $titik->nama_titik ?? 'Titik Parkir' }}"
                                            class="pt-thumb pt-preview-trigger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ptPhotoModal"
                                            data-img="{{ $fotoUrl }}"
                                            data-title="{{ $titik->nama_titik ?? 'Foto Titik Parkir' }}"
                                        >
                                        <button
                                            type="button"
                                            class="btn pt-btn-preview pt-preview-trigger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ptPhotoModal"
                                            data-img="{{ $fotoUrl }}"
                                            data-title="{{ $titik->nama_titik ?? 'Foto Titik Parkir' }}"
                                        >
                                            Lihat
                                        </button>
                                    </div>
                                @else
                                    <span class="small" style="color: rgba(148, 163, 184, 0.7);">Tidak ada foto</span>
                                @endif
                            </td>
                            <td>
                                <span class="pt-badge-pending">{{ $status }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <form method="POST" action="{{ route('verifikasi.approve', $item->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn pt-btn-approve">
                                            Approve
                                        </button>
                                    </form>

                                    <button
                                        type="button"
                                        class="btn pt-btn-reject pt-reject-trigger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ptRejectModal"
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
                            <td colspan="6" class="text-center py-5" style="color: rgba(148, 163, 184, 0.75);">
                                Tidak ada pengajuan yang menunggu verifikasi saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL PREVIEW FOTO --}}
<div class="modal fade" id="ptPhotoModal" tabindex="-1" aria-labelledby="ptPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content pt-modal-content">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title fw-bold" id="ptPhotoModalLabel">Preview Foto Titik</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center pt-1">
                <img id="ptPhotoModalImg" src="" alt="Preview Foto" class="img-fluid rounded-3" style="max-height: 70vh; border: 1px solid rgba(255,255,255,0.1);">
            </div>
        </div>
    </div>
</div>

{{-- MODAL REJECT CATATAN --}}
<div class="modal fade" id="ptRejectModal" tabindex="-1" aria-labelledby="ptRejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pt-modal-content">
            <form method="POST" id="ptRejectForm" action="">
                @csrf
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title fw-bold" id="ptRejectModalLabel">Tolak Pengajuan Titik</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="small mb-3" style="color: #cbd5e1;">
                        Anda akan menolak pengajuan <strong id="ptRejectTargetName" class="text-white">-</strong>. Berikan alasan yang jelas untuk pemohon:
                    </p>
                    <label for="ptRejectCatatan" class="form-label small fw-semibold text-light">Catatan Penolakan</label>
                    <textarea
                        id="ptRejectCatatan"
                        name="catatan"
                        rows="3"
                        class="form-control pt-textarea"
                        placeholder="Contoh: Lokasi berada di zona larangan parkir / foto kurang jelas"
                        required
                    ></textarea>
                </div>
                <div class="modal-footer border-0 pt-1">
                    <button type="button" class="btn btn-sm btn-outline-secondary text-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn pt-btn-reject">Kirim Penolakan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoModalImg = document.getElementById('ptPhotoModalImg');
    const photoModalLabel = document.getElementById('ptPhotoModalLabel');
    const rejectForm = document.getElementById('ptRejectForm');
    const rejectTargetName = document.getElementById('ptRejectTargetName');
    const rejectCatatan = document.getElementById('ptRejectCatatan');

    document.querySelectorAll('.pt-preview-trigger').forEach(function (el) {
        el.addEventListener('click', function () {
            photoModalImg.src = el.getAttribute('data-img') || '';
            photoModalLabel.textContent = el.getAttribute('data-title') || 'Preview Foto Titik';
        });
    });

    document.querySelectorAll('.pt-reject-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            rejectForm.action = btn.getAttribute('data-action') || '';
            rejectTargetName.textContent = btn.getAttribute('data-title') || 'Titik Parkir';
            rejectCatatan.value = '';
        });
    });
});
</script>
@endsection