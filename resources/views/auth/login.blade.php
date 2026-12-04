@extends('layouts.app')

@section('title', 'Masuk — Parkir Tertib Pekanbaru')
@section('breadcrumb', 'Masuk')
@section('page_title', 'Masuk ke Sistem Parkir Tertib')

@section('content')
<div class="card" style="max-width: 480px; margin: 2rem auto; padding: 1.5rem;">
    <h2 style="margin-bottom: 1rem;">Login Petugas &amp; Jukir</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label for="email" style="display: block; margin-bottom: 0.35rem; font-weight: 600;">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="password" style="display: block; margin-bottom: 0.35rem; font-weight: 600;">Password</label>
            <input type="password" id="password" name="password" required
                   style="width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 6px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
    </form>

    <hr style="margin: 1.5rem 0;">

    <div>
        <p style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Quick-Fill Akun Simulasi (password: <code>password</code>):</p>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="fillLogin('jukir@test.com')">Jukir</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="fillLogin('korwil@test.com')">Korwil</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="fillLogin('verif@test.com')">Dishub Verif</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="fillLogin('retribusi@test.com')">Dishub Retribusi</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
@endsection
