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

        <div class="d-flex justify-content-between align-items-start mt-3">

            <div>

                <h1 class="h3 mb-1">
                    Detail Tagihan
                </h1>

                <p class="text-muted mb-0">
                    Informasi lengkap tagihan retribusi.
                </p>

            </div>

            @if($tagihan->status === 'Lunas')

                <span class="badge bg-success fs-6">
                    Lunas
                </span>

            @else

                <span class="badge bg-warning text-dark fs-6">
                    Belum Lunas
                </span>

            @endif

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    <div class="row g-4">

        {{-- Informasi Tagihan --}}
        <div class="col-lg-6">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body p-4">

                    <h2 class="h5 mb-4">
                        Informasi Tagihan
                    </h2>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Kode Referensi
                        </small>

                        <strong>
                            {{ $tagihan->kode_referensi }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Periode
                        </small>

                        <strong>
                            {{ $tagihan->periode }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Nominal
                        </small>

                        <strong class="fs-4">
                            Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Status
                        </small>

                        @if($tagihan->status === 'Lunas')

                            <span class="badge bg-success">
                                Lunas
                            </span>

                        @else

                            <span class="badge bg-warning text-dark">
                                Belum Lunas
                            </span>

                        @endif

                    </div>

                    <div>

                        <small class="text-muted d-block">
                            Tanggal Bayar
                        </small>

                        @if($tagihan->tanggal_bayar)

                            {{ \Carbon\Carbon::parse($tagihan->tanggal_bayar)->format('d-m-Y H:i') }}

                        @else

                            <span class="text-muted">
                                Belum dibayar
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- Informasi Titik --}}
        <div class="col-lg-6">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body p-4">

                    <h2 class="h5 mb-4">
                        Informasi Titik Parkir
                    </h2>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Nama Titik
                        </small>

                        <strong>
                            {{ $tagihan->nama_titik }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Pemilik / Jukir
                        </small>

                        <strong>
                            {{ $tagihan->nama_pemilik ?? '-' }}
                        </strong>

                        @if($tagihan->email_pemilik)

                            <div class="small text-muted">
                                {{ $tagihan->email_pemilik }}
                            </div>

                        @endif

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Jenis Kendaraan
                        </small>

                        {{ $tagihan->jenis_kendaraan ?? '-' }}

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Kapasitas
                        </small>

                        {{ $tagihan->kapasitas ?? '-' }}

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">
                            Ruas Jalan
                        </small>

                        {{ $tagihan->nama_ruas ?? '-' }}

                    </div>

                    <div>

                        <small class="text-muted d-block">
                            Kecamatan
                        </small>

                        {{ $tagihan->kecamatan ?? '-' }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Lokasi --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-body p-4">

            <h2 class="h5 mb-4">
                Lokasi Titik Parkir
            </h2>

            <div class="row">

                <div class="col-md-6">

                    <small class="text-muted d-block">
                        Latitude
                    </small>

                    <strong>
                        {{ $tagihan->latitude ?? '-' }}
                    </strong>

                </div>

                <div class="col-md-6">

                    <small class="text-muted d-block">
                        Longitude
                    </small>

                    <strong>
                        {{ $tagihan->longitude ?? '-' }}
                    </strong>

                </div>

            </div>

        </div>

    </div>

    {{-- Action --}}
    @if($tagihan->status === 'Belum Lunas')

        <div class="card shadow-sm border-0 mt-4">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h2 class="h5 mb-1">
                            Konfirmasi Pembayaran
                        </h2>

                        <p class="text-muted mb-0">
                            Tandai tagihan ini sebagai sudah dibayar.
                        </p>

                    </div>

                    <form
                        action="{{ route('retribusi.lunas', $tagihan->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin tagihan ini sudah dibayar?')"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-success"
                        >
                            Tandai Lunas
                        </button>

                    </form>

                </div>

            </div>

        </div>

    @endif

</div>
@endsection