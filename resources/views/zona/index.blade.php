@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kelola Zona Parkir</h1>
            <p class="text-muted mb-0">
                Kelola ruas, status zona, jam operasional, dan tarif retribusi.
            </p>
        </div>

        <a href="{{ route('zona.create') }}" class="btn btn-primary">
            + Tambah Zona
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <form
                action="{{ route('zona.index') }}"
                method="GET"
                class="row g-3 align-items-end"
            >

                <div class="col-md-6">
                    <label for="search" class="form-label">
                        Cari Zona
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Nama ruas atau kecamatan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4">
                    <label for="status_zona" class="form-label">
                        Status Zona
                    </label>

                    <select
                        id="status_zona"
                        name="status_zona"
                        class="form-select"
                    >
                        <option value="">Semua Status</option>

                        <option
                            value="diizinkan"
                            {{ request('status_zona') === 'diizinkan' ? 'selected' : '' }}
                        >
                            Diizinkan
                        </option>

                        <option
                            value="dilarang"
                            {{ request('status_zona') === 'dilarang' ? 'selected' : '' }}
                        >
                            Dilarang
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Filter
                    </button>

                    <a
                        href="{{ route('zona.index') }}"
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
                            <th>Nama Ruas</th>
                            <th>Kecamatan</th>
                            <th>Status</th>
                            <th>Jam</th>
                            <th>Tarif Retribusi</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($zona as $item)

                            <tr>

                                <td>
                                    {{ $zona->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $item->nama_ruas }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $item->kecamatan }}
                                </td>

                                <td>

                                    @if($item->status_zona === 'diizinkan')

                                        <span class="badge bg-success">
                                            Diizinkan
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            Dilarang
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->tarif_retribusi, 0, ',', '.') }}
                                </td>

                                <td>

                                    <div class="d-flex gap-2">

                                        <a
                                            href="{{ route('zona.edit', $item->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('zona.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus zona ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="7"
                                    class="text-center py-5 text-muted"
                                >
                                    Belum ada data zona.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($zona->hasPages())

            <div class="card-footer bg-white border-0">
                {{ $zona->links() }}
            </div>

        @endif

    </div>

</div>
@endsection