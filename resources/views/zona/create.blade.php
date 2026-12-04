    @extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a
            href="{{ route('zona.index') }}"
            class="text-decoration-none"
        >
            ← Kembali ke Zona
        </a>

        <h1 class="h3 mt-3 mb-1">
            Tambah Zona Parkir
        </h1>

        <p class="text-muted mb-0">
            Tambahkan ruas parkir beserta aturan operasional dan tarif retribusinya.
        </p>
    </div>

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

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form
                action="{{ route('zona.store') }}"
                method="POST"
            >

                @csrf

                <div class="row g-4">

                    {{-- Nama Ruas --}}
                    <div class="col-md-6">

                        <label
                            for="nama_ruas"
                            class="form-label"
                        >
                            Nama Ruas
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_ruas"
                            name="nama_ruas"
                            class="form-control @error('nama_ruas') is-invalid @enderror"
                            value="{{ old('nama_ruas') }}"
                            placeholder="Contoh: Jl. Cut Nyak Dhien"
                            required
                        >

                        @error('nama_ruas')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Kecamatan --}}
                    <div class="col-md-6">

                        <label
                            for="kecamatan"
                            class="form-label"
                        >
                            Kecamatan
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="kecamatan"
                            name="kecamatan"
                            class="form-control @error('kecamatan') is-invalid @enderror"
                            value="{{ old('kecamatan') }}"
                            placeholder="Contoh: Sukajadi"
                            required
                        >

                        @error('kecamatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">

                        <label
                            for="status_zona"
                            class="form-label"
                        >
                            Status Zona
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="status_zona"
                            name="status_zona"
                            class="form-select @error('status_zona') is-invalid @enderror"
                            required
                        >

                            <option value="">
                                Pilih status
                            </option>

                            <option
                                value="diizinkan"
                                {{ old('status_zona') === 'diizinkan' ? 'selected' : '' }}
                            >
                                Diizinkan
                            </option>

                            <option
                                value="dilarang"
                                {{ old('status_zona') === 'dilarang' ? 'selected' : '' }}
                            >
                                Dilarang
                            </option>

                        </select>

                        @error('status_zona')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Tarif --}}
                    <div class="col-md-6">

                        <label
                            for="tarif_retribusi"
                            class="form-label"
                        >
                            Tarif Retribusi
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                id="tarif_retribusi"
                                name="tarif_retribusi"
                                class="form-control @error('tarif_retribusi') is-invalid @enderror"
                                value="{{ old('tarif_retribusi') }}"
                                min="0"
                                step="1"
                                placeholder="5000"
                                required
                            >

                        </div>

                        @error('tarif_retribusi')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Jam Mulai --}}
                    <div class="col-md-6">

                        <label
                            for="jam_mulai"
                            class="form-label"
                        >
                            Jam Mulai
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            id="jam_mulai"
                            name="jam_mulai"
                            class="form-control @error('jam_mulai') is-invalid @enderror"
                            value="{{ old('jam_mulai') }}"
                            required
                        >

                        @error('jam_mulai')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Jam Selesai --}}
                    <div class="col-md-6">

                        <label
                            for="jam_selesai"
                            class="form-label"
                        >
                            Jam Selesai
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            id="jam_selesai"
                            name="jam_selesai"
                            class="form-control @error('jam_selesai') is-invalid @enderror"
                            value="{{ old('jam_selesai') }}"
                            required
                        >

                        @error('jam_selesai')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('zona.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Simpan Zona
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection