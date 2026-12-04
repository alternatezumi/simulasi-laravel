@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4">

        <div>
            <h1 class="h3 mb-1">
                Laporan Retribusi
            </h1>

            <p class="text-muted mb-0">
                Rekapitulasi tagihan dan pembayaran retribusi parkir.
            </p>
        </div>

        <a
            href="{{ route('retribusi.index') }}"
            class="btn btn-outline-secondary"
        >
            ← Kelola Retribusi
        </a>

    </div>

    {{-- Filter --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <form
                action="{{ route('laporan.retribusi') }}"
                method="GET"
                class="row g-3 align-items-end"
            >

                {{-- Periode --}}
                <div class="col-md-5">

                    <label
                        for="periode"
                        class="form-label"
                    >
                        Periode
                    </label>

                    <input
                        type="text"
                        id="periode"
                        name="periode"
                        class="form-control"
                        value="{{ request('periode') }}"
                        placeholder="Contoh: Desember 2026"
                    >

                </div>

                {{-- Status --}}
                <div class="col-md-5">

                    <label
                        for="status"
                        class="form-label"
                    >
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="form-select"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="Lunas"
                            {{ request('status') === 'Lunas' ? 'selected' : '' }}
                        >
                            Lunas
                        </option>

                        <option
                            value="Belum Lunas"
                            {{ request('status') === 'Belum Lunas' ? 'selected' : '' }}
                        >
                            Belum Lunas
                        </option>

                    </select>

                </div>

                {{-- Action --}}
                <div class="col-md-2 d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Filter
                    </button>

                    <a
                        href="{{ route('laporan.retribusi') }}"
                        class="btn btn-outline-secondary"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>

    </div>

    {{-- Summary --}}
    <div class="row g-4 mb-4">

        {{-- Total Tagihan --}}
        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="text-muted small mb-2">
                        Total Tagihan
                    </div>

                    <div class="fs-3 fw-bold">
                        Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                    </div>

                    <div class="small text-muted mt-2">
                        Seluruh tagihan pada filter aktif.
                    </div>

                </div>

            </div>

        </div>

        {{-- Total Lunas --}}
        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="text-muted small mb-2">
                        Total Lunas
                    </div>

                    <div class="fs-3 fw-bold text-success">
                        Rp {{ number_format($totalLunas, 0, ',', '.') }}
                    </div>

                    <div class="small text-muted mt-2">
                        Total retribusi yang sudah dibayar.
                    </div>

                </div>

            </div>

        </div>

        {{-- Total Belum Lunas --}}
        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="text-muted small mb-2">
                        Total Belum Lunas
                    </div>

                    <div class="fs-3 fw-bold text-warning">
                        Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}
                    </div>

                    <div class="small text-muted mt-2">
                        Total tagihan yang belum dibayar.
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h2 class="h5 mb-1">
                        Rekap Tagihan
                    </h2>

                    <div class="small text-muted">
                        {{ $tagihan->count() }} data ditemukan
                    </div>
                </div>

                {{-- Tombol PDF akan kita aktifkan nanti --}}
                            <a
                href="{{ route('laporan.retribusi.pdf', request()->query()) }}"
                class="btn btn-danger"
            >
                Export PDF
            </a>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th width="60">
                                #
                            </th>

                            <th>
                                Kode Referensi
                            </th>

                            <th>
                                Titik Parkir
                            </th>

                            <th>
                                Pemilik
                            </th>

                            <th>
                                Periode
                            </th>

                            <th>
                                Nominal
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tagihan as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>

                                    <strong>
                                        {{ $item->kode_referensi }}
                                    </strong>

                                </td>

                                <td>

                                    <strong>
                                        {{ $item->nama_titik }}
                                    </strong>

                                    @if($item->nama_ruas)

                                        <div class="small text-muted">
                                            {{ $item->nama_ruas }}
                                        </div>

                                    @endif

                                </td>

                                <td>
                                    {{ $item->nama_pemilik ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->periode }}
                                </td>

                                <td>

                                    <strong>
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </strong>

                                </td>

                                <td>

                                    @if($item->status === 'Lunas')

                                        <span class="badge bg-success">
                                            Lunas
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Belum Lunas
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center py-5 text-muted"
                                >
                                    Tidak ada data retribusi
                                    untuk filter yang dipilih.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                    @if($tagihan->count() > 0)

                        <tfoot class="table-light">

                            <tr>

                                <th colspan="5" class="text-end">
                                    Total:
                                </th>

                                <th>
                                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                                </th>

                                <th></th>

                            </tr>

                        </tfoot>

                    @endif

                </table>

            </div>

        </div>

    </div>

</div>
@endsection