@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">

        <a
            href="{{ route('retribusi.index') }}"
            class="text-decoration-none"
        >
            ← Kembali ke Retribusi
        </a>

        <h1 class="h3 mt-3 mb-1">
            Terbitkan Tagihan Retribusi
        </h1>

        <p class="text-muted mb-0">
            Buat tagihan retribusi baru untuk titik parkir yang aktif.
        </p>

    </div>

    {{-- Error --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <strong>
                Terdapat kesalahan pada input:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- Flash --}}
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form
                action="{{ route('retribusi.store') }}"
                method="POST"
            >

                @csrf

                {{-- Titik Parkir --}}
                <div class="mb-4">

                    <label
                        for="titik_parkir_id"
                        class="form-label"
                    >
                        Titik Parkir
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        id="titik_parkir_id"
                        name="titik_parkir_id"
                        class="form-select @error('titik_parkir_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            Pilih titik parkir
                        </option>

                        @foreach($titikParkir as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ old('titik_parkir_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->nama_titik }}
                                —
                                {{ $item->nama_ruas ?? 'Tanpa ruas' }}
                                —
                                {{ $item->kecamatan ?? 'Tanpa kecamatan' }}
                            </option>

                        @endforeach

                    </select>

                    @error('titik_parkir_id')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                    <div class="form-text">
                        Hanya titik parkir dengan status peta
                        <strong>hijau</strong>
                        yang dapat diterbitkan tagihan.
                    </div>

                </div>

                <div class="row g-4">

                    {{-- Periode --}}
                    <div class="col-md-6">

                        <label
                            for="periode"
                            class="form-label"
                        >
                            Periode
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="periode"
                            name="periode"
                            class="form-control @error('periode') is-invalid @enderror"
                            value="{{ old('periode') }}"
                            placeholder="Contoh: Desember 2026"
                            required
                        >

                        @error('periode')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- Nominal --}}
                    <div class="col-md-6">

                        <label
                            for="nominal"
                            class="form-label"
                        >
                            Nominal Retribusi
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                id="nominal"
                                name="nominal"
                                class="form-control @error('nominal') is-invalid @enderror"
                                value="{{ old('nominal') }}"
                                min="0"
                                step="1"
                                placeholder="5000"
                                required
                            >

                        </div>

                        @error('nominal')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

                <hr class="my-4">

                <div class="alert alert-info">

                    <strong>Informasi:</strong>

                    <ul class="mb-0 mt-2">

                        <li>
                            Sistem akan membuat
                            <strong>kode referensi unik</strong>.
                        </li>

                        <li>
                            Status awal tagihan adalah
                            <strong>Belum Lunas</strong>.
                        </li>

                        <li>
                            Tagihan yang sudah ada untuk titik parkir
                            dan periode yang sama tidak dapat dibuat ulang.
                        </li>

                    </ul>

                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('retribusi.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Terbitkan Tagihan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection