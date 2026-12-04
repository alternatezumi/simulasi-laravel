@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

    .pt-login-shell {
        min-height: calc(100vh - 96px);
        background:
            radial-gradient(circle at 15% 20%, rgba(6, 182, 212, 0.14), transparent 38%),
            radial-gradient(circle at 85% 80%, rgba(99, 102, 241, 0.16), transparent 40%),
            #090d16;
        color: #f1f5f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        border-radius: 1rem;
        padding: 2rem 1rem;
    }

    .pt-login-card {
        width: 100%;
        max-width: 460px;
        background: rgba(17, 24, 39, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 1.25rem;
        box-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.65), 0 0 32px -12px rgba(6, 182, 212, 0.18);
        position: relative;
        overflow: hidden;
    }

    .pt-login-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #06b6d4, #6366f1);
    }

    .pt-brand-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        letter-spacing: -0.02em;
        background: linear-gradient(90deg, #22d3ee, #818cf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .pt-subtitle {
        color: rgba(226, 232, 240, 0.62);
        font-size: 0.875rem;
    }

    .pt-team-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #67e8f9;
        background: rgba(6, 182, 212, 0.1);
        border: 1px solid rgba(6, 182, 212, 0.28);
    }

    .pt-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 0.4rem;
    }

    .pt-input {
        background: rgba(9, 13, 22, 0.72) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
        border-radius: 0.75rem !important;
        padding: 0.7rem 0.95rem !important;
        font-size: 0.92rem !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .pt-input::placeholder {
        color: rgba(148, 163, 184, 0.55);
    }

    .pt-input:focus {
        border-color: rgba(6, 182, 212, 0.7) !important;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.16) !important;
        outline: none;
    }

    .pt-btn-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #6366f1 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 0.75rem;
        padding: 0.75rem 1.25rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }

    .pt-btn-primary:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -6px rgba(6, 182, 212, 0.45), 0 4px 14px -4px rgba(99, 102, 241, 0.45);
    }

    .pt-divider {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: rgba(148, 163, 184, 0.7);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .pt-divider::before,
    .pt-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: rgba(255, 255, 255, 0.08);
    }

    .pt-quick-pill {
        background: rgba(15, 23, 42, 0.75);
        border: 1px solid rgba(255, 255, 255, 0.09);
        color: #cbd5e1;
        border-radius: 0.75rem;
        padding: 0.55rem 0.75rem;
        text-align: left;
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        cursor: pointer;
    }

    .pt-quick-pill:hover {
        transform: translateY(-2px);
        border-color: rgba(6, 182, 212, 0.45);
        box-shadow: 0 6px 18px -6px rgba(6, 182, 212, 0.35);
        color: #ffffff;
    }

    .pt-quick-pill.is-active {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.16), rgba(99, 102, 241, 0.18));
        border-color: rgba(6, 182, 212, 0.65);
        box-shadow: 0 0 16px -4px rgba(6, 182, 212, 0.4);
        color: #f8fafc;
    }

    .pt-quick-role {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .pt-quick-email {
        display: block;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.68rem;
        color: #67e8f9;
        margin-top: 0.18rem;
        opacity: 0.85;
    }

    .pt-ready-indicator {
        display: none;
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.38);
        color: #6ee7b7;
        border-radius: 0.65rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.78rem;
    }

    .pt-ready-indicator.show {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .pt-toggle-pw {
        background: rgba(9, 13, 22, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-left: none;
        color: #94a3b8;
        border-radius: 0 0.75rem 0.75rem 0;
        padding: 0 0.85rem;
        cursor: pointer;
    }

    .pt-toggle-pw:hover {
        color: #22d3ee;
    }

    .pt-pw-group .pt-input {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
</style>

<div class="pt-login-shell d-flex align-items-center justify-content-center">
    <div class="pt-login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="pt-team-chip mb-3">
                <span>●</span> Tim Vectora • Pekanbaru
            </span>
            <h1 class="h4 pt-brand-title mb-2">ParkirTertib — Portal Operasional</h1>
            <p class="pt-subtitle mb-0">
                Sistem Manajemen Perizinan &amp; Retribusi Parkir Terpadu
            </p>
        </div>

        @if ($errors->any())
            <div class="alert border-0 mb-3 py-2 px-3" style="background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35) !important; color: #fca5a5; border-radius: 0.75rem; font-size: 0.83rem;">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert border-0 mb-3 py-2 px-3" style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35) !important; color: #6ee7b7; border-radius: 0.75rem; font-size: 0.83rem;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="ptLoginForm" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label pt-label">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control pt-input @error('email') is-invalid @enderror"
                    placeholder="nama@test.com"
                    required
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback" style="color: #fda4af;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label pt-label">Kata Sandi</label>
                <div class="input-group pt-pw-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control pt-input @error('password') is-invalid @enderror"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                    <button type="button" class="pt-toggle-pw" id="ptTogglePassword" title="Tampilkan / Sembunyikan">
                        👁
                    </button>
                </div>
                @error('password')
                    <div class="d-block invalid-feedback" style="color: #fda4af;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn pt-btn-primary w-100 mb-3">
                Masuk ke Portal
            </button>
        </form>

        <div id="ptReadyIndicator" class="pt-ready-indicator mb-3" role="status" aria-live="polite">
            <span>✓</span>
            <span id="ptReadyText">Akun siap di-login.</span>
        </div>

        <div class="pt-divider mb-3">Quick-Fill Akun Simulasi (1 Klik)</div>

        <div class="row g-2" id="ptQuickFillGrid">
            <div class="col-6">
                <button
                    type="button"
                    class="pt-quick-pill w-100"
                    data-role="Juru Parkir"
                    data-email="jukir@test.com"
                    data-password="password"
                >
                    <span class="pt-quick-role">Juru Parkir</span>
                    <span class="pt-quick-email">jukir@test.com</span>
                </button>
            </div>
            <div class="col-6">
                <button
                    type="button"
                    class="pt-quick-pill w-100"
                    data-role="Korwil"
                    data-email="korwil@test.com"
                    data-password="password"
                >
                    <span class="pt-quick-role">Korwil</span>
                    <span class="pt-quick-email">korwil@test.com</span>
                </button>
            </div>
            <div class="col-6">
                <button
                    type="button"
                    class="pt-quick-pill w-100"
                    data-role="Verifikator Dishub"
                    data-email="verif@test.com"
                    data-password="password"
                >
                    <span class="pt-quick-role">Verifikator Dishub</span>
                    <span class="pt-quick-email">verif@test.com</span>
                </button>
            </div>
            <div class="col-6">
                <button
                    type="button"
                    class="pt-quick-pill w-100"
                    data-role="Petugas Retribusi"
                    data-email="retribusi@test.com"
                    data-password="password"
                >
                    <span class="pt-quick-role">Petugas Retribusi</span>
                    <span class="pt-quick-email">retribusi@test.com</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('ptTogglePassword');
    const indicator = document.getElementById('ptReadyIndicator');
    const indicatorText = document.getElementById('ptReadyText');
    const quickButtons = document.querySelectorAll('.pt-quick-pill');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleBtn.textContent = isHidden ? '🙈' : '👁';
        });
    }

    quickButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const email = btn.getAttribute('data-email');
            const password = btn.getAttribute('data-password');
            const role = btn.getAttribute('data-role');

            emailInput.value = email;
            passwordInput.value = password;

            quickButtons.forEach(function (b) {
                b.classList.remove('is-active');
            });
            btn.classList.add('is-active');

            indicatorText.textContent = 'Akun ' + role + ' (' + email + ') siap di-login.';
            indicator.classList.add('show');
        });
    });
});
</script>
@endsection