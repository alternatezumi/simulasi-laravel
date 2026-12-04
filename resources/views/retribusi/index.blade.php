@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Retribusi Parkir</h1>
            <p class="text-muted mb-0">
                Kelola tagihan, pembayaran, dan status retribusi parkir.
            </p>
        </div>

        <a
            href="{{ route('retribusi.create') }}"
            class="btn btn-primary"
        >
            + Terbitkan Tagihan
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <form
                action="{{ route('retribusi.index') }}"
                method="GET"
                class="row g-3 align-items-end"
            >

                {{-- Search --}}
                <div class="col-md-4">

                    <label
                        for="search"
                        class="form-label"
                    >
                        Pencarian
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Kode, titik parkir, pemilik..."
                    >

                </div>

                {{-- Periode --}}
                <div class="col-md-3">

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
                <div class="col-md-3">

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
                            value="Belum Lunas"
                            {{ request('status') === 'Belum Lunas' ? 'selected' : '' }}
                        >
                            Belum Lunas
                        </option>

                        <option
                            value="Lunas"
                            {{ request('status') === 'Lunas' ? 'selected' : '' }}
                        >
                            Lunas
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
                        href="{{ route('retribusi.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th width="60">#</th>
                            <th>Kode Referensi</th>
                            <th>Titik Parkir</th>
                            <th>Pemilik</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th width="190">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tagihan as $item)

                            <tr>

                                <td>
                                    {{ $tagihan->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $item->kode_referensi }}
                                    </strong>
                                </td>

                                <td>

                                    <div>
                                        <strong>
                                            {{ $item->nama_titik }}
                                        </strong>
                                    </div>

                                    @if($item->nama_ruas)
                                        <small class="text-muted">
                                            {{ $item->nama_ruas }}
                                            @if($item->kecamatan)
                                                · {{ $item->kecamatan }}
                                            @endif
                                        </small>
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

                                <td>

                                    <div class="d-flex gap-2">

                                        <a
                                            href="{{ route('retribusi.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Detail
                                        </a>

                                        @if($item->status === 'Belum Lunas')

                                            <form
                                                action="{{ route('retribusi.lunas', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Tandai tagihan ini sebagai Lunas?')"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-success"
                                                >
                                                    Bayar
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="text-center py-5 text-muted"
                                >
                                    Belum ada tagihan retribusi.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($tagihan->hasPages())

            <div class="card-footer bg-white border-0">

                {{ $tagihan->links() }}

            </div>

        @endif

    </div>

</div>
@endsection